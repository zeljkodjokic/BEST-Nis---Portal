package rs.bestnis.portal.organization;

import java.time.LocalDate;
import java.time.ZoneId;
import java.util.List;
import java.util.UUID;
import java.util.concurrent.CountDownLatch;
import java.util.concurrent.Executors;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.MediaType;
import org.springframework.test.web.servlet.MockMvc;
import org.springframework.test.web.servlet.setup.MockMvcBuilders;
import org.springframework.web.context.WebApplicationContext;
import org.springframework.web.server.ResponseStatusException;
import rs.bestnis.portal.DatabaseIntegrationTest;
import rs.bestnis.portal.admissions.Admission;
import rs.bestnis.portal.admissions.AdmissionService;
import rs.bestnis.portal.members.Member;
import rs.bestnis.portal.members.MemberService;
import static org.assertj.core.api.Assertions.*;
import static org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.*;
import static org.springframework.security.test.web.servlet.setup.SecurityMockMvcConfigurers.springSecurity;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.*;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.*;

class HrVotingFlowTest extends DatabaseIntegrationTest {
    @Autowired HrVotingService voting;
    @Autowired OrganizationService organization;
    @Autowired AdmissionService admissions;
    @Autowired MemberService members;
    @Autowired WebApplicationContext context;
    MockMvc mvc;
    LocalDate today = LocalDate.now(ZoneId.of("Europe/Belgrade"));
    UUID head;

    @BeforeEach
    void setUp() {
        clearRecords();
        mvc = MockMvcBuilders.webAppContextSetup(context).apply(springSecurity()).build();
        head = member(true);
        organization.assignMandate(head, "VP_HR", today, today.plusYears(1), "SK-HR", "sekretar");
    }

    @Test
    void departmentAndHeadDoNotGrantVotingRightsAndAdmissionNeedsRegularCategory() {
        UUID id = member(false);
        var department = department(id, null);
        assertThat(voting.profile(id).hasVotingRight()).isFalse();
        assertThat(voting.profile(head).hasVotingRight()).isFalse();
        var granted = grant(id, department.id(), today, null);
        assertThat(granted.hasVotingRight()).isTrue();
        assertThat(granted.eligibleForAdmission()).isFalse();
        members.changeCategory(id, 0, Member.Category.REGULAR, "SK-REG", "sekretar");
        assertThat(voting.profile(id).eligibleForAdmission()).isTrue();
        members.changeCategory(id, 1, Member.Category.YOUNG, "SK-YOUNG", "sekretar");
        assertThat(voting.profile(id).hasVotingRight()).isTrue();
        assertThat(voting.profile(id).eligibleForAdmission()).isFalse();
    }

    @Test
    void grantsRequireOwnHrMembershipAndContainedDates() {
        UUID id = member(false);
        UUID other = member(false);
        var department = department(id, today.plusDays(10));
        assertConflict(() -> grant(other, department.id(), today, today.plusDays(2)));
        organization.assignMandate(head, "VP_IT", today, today.plusYears(1), "SK-IT", "sekretar");
        var itHead = organization.profile(head).mandates().stream().filter(m -> m.positionCode().equals("VP_IT")).findFirst().orElseThrow();
        var it = organization.assignDepartment(other, "IT", today, null, itHead.id(), "IT-1", "sekretar").departments().getFirst();
        assertConflict(() -> grant(other, it.id(), today, null));
        assertConflict(() -> grant(id, department.id(), today.minusDays(1), today.plusDays(1)));
        assertConflict(() -> grant(id, department.id(), today, null));
        assertConflict(() -> grant(id, department.id(), today, today.plusDays(11)));
        assertConflict(() -> grant(id, department.id(), today, today));
        var result = grant(id, department.id(), today, today.plusDays(10));
        assertThat(result.entitlements().getFirst().effectiveEndsOn()).isEqualTo(today.plusDays(10));
        assertThat(voting.profile(other).entitlements()).isEmpty();
    }

    @Test
    void adjacentGrantsAreAllowedAndOverlapsAndDuplicateRequestsConflict() {
        UUID id = member(false);
        var d = department(id, null);
        grant(id, d.id(), today, today.plusDays(2));
        assertConflict(() -> grant(id, d.id(), today, today.plusDays(2)));
        assertConflict(() -> grant(id, d.id(), today.plusDays(1), null));
        var result = grant(id, d.id(), today.plusDays(2), null);
        assertThat(result.entitlements()).extracting(HrVotingService.Entitlement::status)
                .containsExactly("SCHEDULED", "ACTIVE");
    }

    @Test
    void endingAndVoidingKeepHistoryAndRejectStaleVersions() {
        UUID id = member(false);
        var d = department(id, null);
        var entitlement = grant(id, d.id(), today, null).entitlements().getFirst();
        assertConflict(() -> voting.end(entitlement.id(), 1, today.plusDays(2), "END", "sekretar"));
        assertConflict(() -> voting.end(entitlement.id(), 0, today, "END", "sekretar"));
        voting.end(entitlement.id(), 0, today.plusDays(2), "END", "sekretar");
        assertConflict(() -> voting.voidGrant(entitlement.id(), 0, "FIX", "sekretar"));
        var result = voting.voidGrant(entitlement.id(), 1, "FIX", "sekretar");
        assertThat(result.hasVotingRight()).isFalse();
        assertThat(result.history()).extracting(HrVotingService.Event::action).containsExactly("GRANTED", "ENDED", "VOIDED");
        assertThat(result.history()).extracting(HrVotingService.Event::endsOn).containsExactly(null, today.plusDays(2), today.plusDays(2));
        assertConflict(() -> voting.voidGrant(entitlement.id(), 2, "FIX", "sekretar"));
        grant(id, d.id(), today, null);
        assertThat(voting.profile(id).hasVotingRight()).isTrue();
    }

    @Test
    void membershipEndingCapsRightsAndRejoiningDoesNotRestoreThem() {
        UUID id = member(false);
        var d = department(id, null);
        grant(id, d.id(), today, null);
        // Simulate elapsed dates with synthetic records; the API only permits dates after registration.
        jdbc.sql("UPDATE department_membership SET starts_on = :date WHERE id = :id")
                .param("date", today.minusDays(2)).param("id", d.id()).update();
        jdbc.sql("UPDATE hr_voting_entitlement SET starts_on = :date WHERE department_membership_id = :id")
                .param("date", today.minusDays(1)).param("id", d.id()).update();
        organization.endDepartment(d.id(), 0, today, "HR-END", "sekretar");
        var ended = voting.profile(id);
        assertThat(ended.hasVotingRight()).isFalse();
        assertThat(ended.entitlements().getFirst().effectiveEndsOn()).isEqualTo(today);
        assertThat(ended.entitlements().getFirst().endsOn()).isNull();
        var rejoined = department(id, null);
        assertThat(voting.profile(id).hasVotingRight()).isFalse();
        organization.voidAssignment(rejoined.id(), false, 0, "HR-REJOIN-FIX", "sekretar");
        members.changeCategory(id, 0, Member.Category.ALUMNI, "SK-ALUMNI", "sekretar");
    }

    @Test
    void voidedMembershipAndEarlyEndInvalidateRightsWithoutRewritingDecisionHistory() {
        UUID id = member(false);
        var d = department(id, null);
        grant(id, d.id(), today.plusDays(5), null);
        organization.endDepartment(d.id(), 0, today.plusDays(2), "HR-END", "sekretar");
        var result = voting.profile(id);
        assertThat(result.entitlements().getFirst().status()).isEqualTo("OUTSIDE_MEMBERSHIP");
        assertThat(result.history().getFirst().startsOn()).isEqualTo(today.plusDays(5));
        organization.voidAssignment(d.id(), false, 1, "HR-FIX", "sekretar");
        assertThat(voting.profile(id).entitlements().getFirst().status()).isEqualTo("MEMBERSHIP_VOIDED");
        assertConflict(() -> grant(id, d.id(), today, null));
        assertThat(voting.profile(id).history()).hasSize(1);
    }

    @Test
    void controllerEnforcesRolesCsrfValidationAndMemberIsolation() throws Exception {
        UUID id = member(false);
        var d = department(id, null);
        String path = "/api/v1/members/" + id + "/hr-voting";
        String body = "{\"departmentMembershipId\":\"" + d.id() + "\",\"startsOn\":\"" + today + "\",\"reference\":\"HR-1\"}";
        mvc.perform(get(path)).andExpect(status().isUnauthorized());
        mvc.perform(get(path).with(user("outsider").roles("MEMBER"))).andExpect(status().isForbidden());
        for (String role : List.of("HR", "IO", "NO")) {
            mvc.perform(get(path).with(user(role).roles(role))).andExpect(status().isOk());
            mvc.perform(post(path).with(user(role).roles(role)).with(csrf())
                    .contentType(MediaType.APPLICATION_JSON).content(body)).andExpect(status().isForbidden());
        }
        mvc.perform(post(path).with(user("sekretar").roles("SECRETARY"))
                .contentType(MediaType.APPLICATION_JSON).content(body)).andExpect(status().isForbidden());
        mvc.perform(post(path).with(user("sekretar").roles("SECRETARY")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(body.replace("HR-1", " "))).andExpect(status().isBadRequest());
        mvc.perform(post(path).with(user("sekretar").roles("SECRETARY")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(body)).andExpect(status().isOk())
                .andExpect(jsonPath("$.hasVotingRight").value(true)).andExpect(jsonPath("$.eligibleForAdmission").value(false));
        var grant = voting.profile(id).entitlements().getFirst();
        for (String action : List.of("end", "void")) {
            var changePath = "/api/v1/organization/hr-voting/" + grant.id() + "/" + action;
            String changeBody = "{\"version\":0,\"endsOn\":\"" + today.plusDays(1) + "\",\"reference\":\"END\"}";
            mvc.perform(post(changePath).with(user("no").roles("NO")).with(csrf())
                    .contentType(MediaType.APPLICATION_JSON).content(changeBody)).andExpect(status().isForbidden());
            mvc.perform(post(changePath).with(user("sekretar").roles("SECRETARY"))
                    .contentType(MediaType.APPLICATION_JSON).content(changeBody)).andExpect(status().isForbidden());
        }
        assertThat(voting.profile(head).entitlements()).isEmpty();
        mvc.perform(get("/api/v1/members/{id}/hr-voting", UUID.randomUUID()).with(user("no").roles("NO")))
                .andExpect(status().isNotFound());
    }

    @Test
    void concurrentDuplicateGrantsProduceOneDecisionAndOneConflict() throws Exception {
        UUID id = member(false);
        var d = department(id, null);
        var gate = new CountDownLatch(1);
        try (var executor = Executors.newFixedThreadPool(2)) {
            var one = executor.submit(() -> { gate.await(); return attemptGrant(id, d.id()); });
            var two = executor.submit(() -> { gate.await(); return attemptGrant(id, d.id()); });
            gate.countDown();
            assertThat(List.of(one.get(), two.get())).containsExactlyInAnyOrder(true, false);
        }
        assertThat(voting.profile(id).history()).hasSize(1);
    }

    @Test
    void concurrentGrantAndMembershipVoidNeverLeaveAnEffectiveRight() throws Exception {
        UUID id = member(false);
        var d = department(id, null);
        var gate = new CountDownLatch(1);
        try (var executor = Executors.newFixedThreadPool(2)) {
            var one = executor.submit(() -> { gate.await(); return attemptGrant(id, d.id()); });
            var two = executor.submit(() -> {
                gate.await();
                organization.voidAssignment(d.id(), false, 0, "HR-FIX", "sekretar");
                return true;
            });
            gate.countDown();
            one.get();
            assertThat(two.get()).isTrue();
        }
        assertThat(voting.profile(id).hasVotingRight()).isFalse();
    }

    private boolean attemptGrant(UUID id, UUID department) {
        try { grant(id, department, today, null); return true; }
        catch (ResponseStatusException error) {
            assertThat(error.getStatusCode().value()).isEqualTo(409);
            return false;
        }
    }

    private OrganizationService.DepartmentMembership department(UUID id, LocalDate end) {
        return organization.assignDepartment(id, "HR", today, end, organization.profile(head).mandates().stream()
                .filter(m -> m.positionCode().equals("VP_HR")).findFirst().orElseThrow().id(), "HR-DEP", "sekretar")
                .departments().stream().filter(d -> !d.voided() && (d.endsOn() == null || d.endsOn().isAfter(today)))
                .findFirst().orElseThrow();
    }

    private HrVotingService.Profile grant(UUID id, UUID department, LocalDate start, LocalDate end) {
        return voting.grant(id, department, start, end, "HR-VOTE", "sekretar");
    }

    private UUID member(boolean regular) {
        UUID id = admissions.create("Probni", "HR član", "Sintetički zapis", "hr").id();
        admissions.decide(id, 0, Admission.Action.HR_ACCEPT_OBSERVER, "HR-1", "hr");
        admissions.decide(id, 1, Admission.Action.HR_PROPOSE_MEMBER, "HR-2", "hr");
        admissions.decide(id, 2, Admission.Action.IO_CONFIRM_MEMBER, "IO-1", "io");
        admissions.decide(id, 3, Admission.Action.REGISTER, "REG-1", "sekretar");
        if (regular) members.changeCategory(id, 0, Member.Category.REGULAR, "SK-1", "sekretar");
        return id;
    }

    private void assertConflict(org.assertj.core.api.ThrowableAssert.ThrowingCallable action) {
        assertThatThrownBy(action).isInstanceOf(ResponseStatusException.class)
                .satisfies(error -> assertThat(((ResponseStatusException) error).getStatusCode().value()).isEqualTo(409));
    }
}
