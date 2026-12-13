package rs.bestnis.portal.organization;

import java.time.LocalDate;
import java.time.ZoneId;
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

class OrganizationFlowTest extends DatabaseIntegrationTest {
    @Autowired OrganizationService organization;
    @Autowired AdmissionService admissions;
    @Autowired MemberService members;
    @Autowired WebApplicationContext context;
    MockMvc mvc;
    LocalDate today = LocalDate.now(ZoneId.of("Europe/Belgrade"));

    @BeforeEach
    void setUp() {
        clearRecords();
        mvc = MockMvcBuilders.webAppContextSetup(context).apply(springSecurity()).build();
    }

    @Test
    void multipleIoPositionsAreAllowedButNoAndSlotConflictsAreRejected() {
        UUID first = member(true);
        UUID second = member(true);
        assign(first, "VP_HR", today, today.plusYears(1));
        assign(first, "VP_IT", today, today.plusYears(1));
        assertConflict(() -> assign(first, "NO_1", today, today.plusMonths(1)));
        assertConflict(() -> assign(second, "VP_HR", today, today.plusMonths(1)));
        assign(second, "NO_1", today, today.plusYears(1));
        assertConflict(() -> assign(second, "NO_2", today, today.plusMonths(1)));
        assertConflict(() -> assign(second, "TREASURER", today, today.plusMonths(1)));
        assertThat(organization.profile(first).mandates()).hasSize(2);
        assertThat(organization.profile(second).mandates()).hasSize(1);
    }

    @Test
    void adjacentTermsAreAllowedAndHistoricalOverlapIsStillRejected() {
        UUID id = member(true);
        assign(id, "TREASURER", today, today.plusDays(10));
        assign(id, "NO_1", today.plusDays(10), today.plusDays(20));
        assertConflict(() -> assign(id, "NO_2", today.plusDays(9), today.plusDays(11)));
        assertConflict(() -> assign(id, "VP_HR", today.minusDays(1), today.plusDays(1)));
        assertConflict(() -> assign(id, "VP_HR", today, today));
        assertConflict(() -> assign(id, "VP_HR", today.plusDays(20), today.plusYears(2)));
    }

    @Test
    void onlyRegularMembersCanReceiveMandatesAndLiveMandatesBlockCategoryChange() {
        UUID young = member(false);
        assertConflict(() -> assign(young, "PRESIDENT", today, today.plusYears(1)));
        UUID id = member(true);
        var mandate = assign(id, "VP_HR", today, today.plusYears(1)).mandates().getFirst();
        assertConflict(() -> members.changeCategory(id, 1, Member.Category.ALUMNI, "SK-2", "sekretar"));
        organization.voidAssignment(mandate.id(), true, 0, "Ispravka odluke", "sekretar");
        members.changeCategory(id, 1, Member.Category.ALUMNI, "SK-2", "sekretar");
        assertThat(members.find(id).category()).isEqualTo(Member.Category.ALUMNI);
        assertThat(organization.profile(id).history()).hasSize(2);
    }

    @Test
    void departmentAppointmentNeedsCorrectHeadAndDoesNotImplicitlyGiveVotingRights() {
        UUID head = member(true);
        UUID person = member(false);
        var mandate = assign(head, "VP_HR", today, today.plusYears(1)).mandates().getFirst();
        assertConflict(() -> organization.assignDepartment(person, "IT", today, null,
                mandate.id(), "IT-1", "sekretar"));
        var result = organization.assignDepartment(person, "HR", today, null, mandate.id(), "HR-1", "sekretar");
        assertThat(result.departments()).hasSize(1);
        assertConflict(() -> organization.assignDepartment(person, "HR", today.plusDays(1), null,
                mandate.id(), "HR-2", "sekretar"));
        var membership = result.departments().getFirst();
        organization.endDepartment(membership.id(), 0, today.plusDays(2), "HR-3", "sekretar");
        organization.assignDepartment(person, "HR", today.plusDays(2), null, mandate.id(), "HR-4", "sekretar");
        assertThat(organization.profile(person).departments()).hasSize(2);
        assertThat(members.find(person).category()).isEqualTo(Member.Category.YOUNG);
    }

    @Test
    void endingOrVoidingAuthorityCannotInvalidateUncorrectedDependentAppointments() {
        UUID head = member(true);
        UUID person = member(false);
        var mandate = assign(head, "VP_HR", today, today.plusYears(1)).mandates().getFirst();
        var membership = organization.assignDepartment(person, "HR", today.plusDays(2), null,
                mandate.id(), "HR-1", "sekretar").departments().getFirst();
        assertConflict(() -> organization.endMandate(mandate.id(), 0, today.plusDays(1), "SK-2", "sekretar"));
        assertConflict(() -> organization.voidAssignment(mandate.id(), true, 0, "SK-2", "sekretar"));
        organization.voidAssignment(membership.id(), false, 0, "Ispravka HR", "sekretar");
        organization.endMandate(mandate.id(), 0, today.plusDays(1), "SK-2", "sekretar");
        assertThat(organization.profile(head).history()).extracting(OrganizationService.Event::endsOn)
                .containsExactly(today.plusYears(1), today.plusDays(1));
        assertConflict(() -> organization.endMandate(mandate.id(), 0, today.plusDays(1), "SK-2", "sekretar"));
    }

    @Test
    void leavingActiveMembershipRequiresClosingDepartments() {
        UUID head = member(true);
        UUID person = member(false);
        var mandate = assign(head, "VP_HR", today, today.plusYears(1)).mandates().getFirst();
        var membership = organization.assignDepartment(person, "HR", today, null,
                mandate.id(), "HR-1", "sekretar").departments().getFirst();
        assertConflict(() -> members.changeCategory(person, 0, Member.Category.ALUMNI, "SK-1", "sekretar"));
        organization.voidAssignment(membership.id(), false, 0, "Ispravka HR", "sekretar");
        members.changeCategory(person, 0, Member.Category.ALUMNI, "SK-1", "sekretar");
    }

    @Test
    void endpointGuardsRequireSecretaryAndCsrf() throws Exception {
        UUID id = member(true);
        mvc.perform(get("/api/v1/members/{id}/organization", id)).andExpect(status().isUnauthorized());
        mvc.perform(get("/api/v1/members/{id}/organization", id).with(user("no").roles("NO")))
                .andExpect(status().isOk());
        var body = "{\"positionCode\":\"PRESIDENT\",\"startsOn\":\"" + today
                + "\",\"endsOn\":\"" + today.plusYears(1) + "\",\"reference\":\"SK-1\"}";
        mvc.perform(post("/api/v1/members/{id}/mandates", id).with(user("hr").roles("HR")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(body)).andExpect(status().isForbidden());
        mvc.perform(post("/api/v1/members/{id}/mandates", id).with(user("sekretar").roles("SECRETARY"))
                .contentType(MediaType.APPLICATION_JSON).content(body)).andExpect(status().isForbidden());
        mvc.perform(post("/api/v1/members/{id}/mandates", id).with(user("sekretar").roles("SECRETARY")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(body)).andExpect(status().isOk());
    }

    @Test
    void concurrentSlotAssignmentsAcceptOnlyOnePerson() throws Exception {
        UUID first = member(true);
        UUID second = member(true);
        var gate = new CountDownLatch(1);
        try (var executor = Executors.newFixedThreadPool(2)) {
            var one = executor.submit(() -> competingAssignment(first, gate));
            var two = executor.submit(() -> competingAssignment(second, gate));
            gate.countDown();
            assertThat(java.util.List.of(one.get(), two.get())).containsExactlyInAnyOrder(true, false);
        }
        assertThat(jdbc.sql("SELECT COUNT(*) FROM organization_mandate").query(Long.class).single()).isEqualTo(1);
    }

    @Test
    void concurrentCategoryChangeAndMandateCannotLeaveAnAlumniWithAMandate() throws Exception {
        UUID id = member(true);
        var gate = new CountDownLatch(1);
        try (var executor = Executors.newFixedThreadPool(2)) {
            var one = executor.submit(() -> competingAssignment(id, gate));
            var two = executor.submit(() -> {
                gate.await();
                try {
                    members.changeCategory(id, 1, Member.Category.ALUMNI, "SK-2", "sekretar");
                    return true;
                } catch (org.springframework.web.server.ResponseStatusException conflict) { return false; }
            });
            gate.countDown();
            assertThat(java.util.List.of(one.get(), two.get())).containsExactlyInAnyOrder(true, false);
        }
        if (members.find(id).category() == Member.Category.ALUMNI) {
            assertThat(organization.profile(id).mandates()).isEmpty();
        } else {
            assertThat(organization.profile(id).mandates()).hasSize(1);
        }
    }

    private boolean competingAssignment(UUID id, CountDownLatch gate) throws InterruptedException {
        gate.await();
        try {
            assign(id, "PRESIDENT", today, today.plusYears(1));
            return true;
        } catch (org.springframework.web.server.ResponseStatusException conflict) { return false; }
    }

    private OrganizationService.Profile assign(UUID id, String position, LocalDate start, LocalDate end) {
        return organization.assignMandate(id, position, start, end, "SK-1", "sekretar");
    }

    private UUID member(boolean regular) {
        UUID id = admissions.create("Probni", "Član", "Sintetički zapis", "hr").id();
        admissions.decide(id, 0, Admission.Action.HR_ACCEPT_OBSERVER, "HR-1", "hr");
        admissions.decide(id, 1, Admission.Action.HR_PROPOSE_MEMBER, "HR-2", "hr");
        admissions.decide(id, 2, Admission.Action.IO_CONFIRM_MEMBER, "IO-1", "io");
        admissions.decide(id, 3, Admission.Action.REGISTER, "REG-1", "sekretar");
        if (regular) members.changeCategory(id, 0, Member.Category.REGULAR, "SK-1", "sekretar");
        return id;
    }

    private void assertConflict(org.assertj.core.api.ThrowableAssert.ThrowingCallable action) {
        assertThatThrownBy(action).isInstanceOf(org.springframework.web.server.ResponseStatusException.class)
                .satisfies(error -> assertThat(((org.springframework.web.server.ResponseStatusException) error)
                        .getStatusCode().value()).isEqualTo(409));
    }
}
