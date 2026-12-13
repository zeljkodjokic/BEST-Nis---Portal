package rs.bestnis.portal.members;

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
import static org.assertj.core.api.Assertions.*;
import static org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.*;
import static org.springframework.security.test.web.servlet.setup.SecurityMockMvcConfigurers.springSecurity;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.*;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.*;

class MemberFlowTest extends DatabaseIntegrationTest {
    @Autowired WebApplicationContext context;
    @Autowired AdmissionService admissions;
    @Autowired MemberService members;
    MockMvc mvc;

    @BeforeEach
    void setUp() {
        clearRecords();
        mvc = MockMvcBuilders.webAppContextSetup(context).apply(springSecurity()).build();
    }

    @Test
    void observersAreAbsentAndRegistrationCreatesExactlyOneYoungMember() {
        UUID id = readyForRegistration("Probni", "Član");
        assertThat(members.list("", null, 0)).isEmpty();
        admissions.decide(id, 3, Admission.Action.REGISTER, "REG-1", "sekretar");
        assertThat(members.find(id).category()).isEqualTo(Member.Category.YOUNG);
        assertThat(members.history(id)).hasSize(1);
        assertThatThrownBy(() -> admissions.decide(id, 3, Admission.Action.REGISTER, "REG-1", "sekretar"))
                .isInstanceOf(org.springframework.web.server.ResponseStatusException.class);
        assertThat(members.list("", null, 0)).hasSize(1);
    }

    @Test
    void memberFailureRollsBackRegistrationAndAdmissionHistory() {
        UUID id = readyForRegistration("Probni", "Član");
        jdbc.sql("""
                INSERT INTO member_registration (admission_id, registered_at, registered_by, decision_reference)
                VALUES (:id, CURRENT_TIMESTAMP, 'synthetic', 'preexisting')
                """).param("id", id).update();
        members.register(id, "Probni", "Član", java.time.OffsetDateTime.now(), "synthetic", "preexisting");
        assertThatThrownBy(() -> admissions.decide(id, 3, Admission.Action.REGISTER, "REG-1", "sekretar"))
                .isInstanceOf(org.springframework.dao.DataIntegrityViolationException.class);
        assertThat(admissions.find(id).stage()).isEqualTo(Admission.Stage.READY_FOR_REGISTER);
        assertThat(admissions.history(id)).hasSize(4);
        assertThat(members.history(id)).hasSize(1);
    }

    @Test
    void readersCannotEditAndNonMembersCannotReadTheBook() throws Exception {
        UUID id = register();
        mvc.perform(get("/api/v1/members")).andExpect(status().isUnauthorized());
        mvc.perform(get("/api/v1/members").with(user("clan").roles("MEMBER")))
                .andExpect(status().isForbidden());
        mvc.perform(get("/api/v1/members").with(user("no").roles("NO")))
                .andExpect(status().isOk()).andExpect(jsonPath("$[0].email").doesNotExist());
        mvc.perform(get("/api/v1/members/{id}", id).with(user("no").roles("NO")))
                .andExpect(status().isOk());
        mvc.perform(put("/api/v1/members/{id}", id).with(user("hr").roles("HR")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(profile(0)))
                .andExpect(status().isForbidden());
        mvc.perform(put("/api/v1/members/{id}", id).with(user("sekretar").roles("SECRETARY"))
                .contentType(MediaType.APPLICATION_JSON).content(profile(0)))
                .andExpect(status().isForbidden());
        mvc.perform(put("/api/v1/members/{id}", id).with(user("sekretar").roles("SECRETARY")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(profile(0)))
                .andExpect(status().isOk()).andExpect(jsonPath("$.email").value("synthetic@example.invalid"));
        assertThat(members.list("izmenjeni", null, 0)).hasSize(1);
        assertThat(members.list("probni", null, 0)).isEmpty();
    }

    @Test
    void categoryChangesRequireReferenceAndRejectStaleOrFutureVersions() throws Exception {
        UUID id = register();
        mvc.perform(post("/api/v1/members/{id}/category", id).with(user("sekretar").roles("SECRETARY")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON)
                .content("{\"version\":0,\"category\":\"REGULAR\",\"reference\":\" \"}"))
                .andExpect(status().isBadRequest());
        members.changeCategory(id, 0, Member.Category.REGULAR, "SK-1", "sekretar");
        assertThatThrownBy(() -> members.update(id, 0, "Drugo", "Ime", "", "", "ispravka", "sekretar"))
                .isInstanceOf(org.springframework.web.server.ResponseStatusException.class);
        assertThatThrownBy(() -> members.changeCategory(id, 99, Member.Category.ALUMNI, "SK-2", "sekretar"))
                .isInstanceOf(org.springframework.web.server.ResponseStatusException.class);
        members.changeCategory(id, 1, Member.Category.HONORARY, "SK-2", "sekretar");
        assertThat(members.history(id)).extracting(MemberService.Event::category)
                .containsExactly(Member.Category.YOUNG, Member.Category.REGULAR, Member.Category.HONORARY);
        assertThat(members.find(id).version()).isEqualTo(2);
    }

    @Test
    void searchTreatsWildcardsLiterallyAndFiltersCategories() {
        register();
        assertThat(members.list("%", null, 0)).isEmpty();
        assertThat(members.list("_", null, 0)).isEmpty();
        assertThat(members.list("prob", Member.Category.YOUNG, 0)).hasSize(1);
        assertThat(members.list("čl", Member.Category.YOUNG, 0)).hasSize(1);
        assertThat(members.list("prob", Member.Category.ALUMNI, 0)).isEmpty();
        assertThat(members.list("", null, 1)).isEmpty();
    }

    @Test
    void concurrentProfileAndCategoryChangesProduceOneEvent() throws Exception {
        UUID id = register();
        var gate = new CountDownLatch(1);
        try (var executor = Executors.newFixedThreadPool(2)) {
            var first = executor.submit(() -> {
                gate.await();
                try {
                    members.changeCategory(id, 0, Member.Category.REGULAR, "SK-1", "sekretar");
                    return true;
                } catch (org.springframework.web.server.ResponseStatusException conflict) { return false; }
            });
            var second = executor.submit(() -> {
                gate.await();
                try {
                    members.update(id, 0, "Drugo", "Ime", "", "", "ispravka", "sekretar");
                    return true;
                } catch (org.springframework.web.server.ResponseStatusException conflict) { return false; }
            });
            gate.countDown();
            assertThat(java.util.List.of(first.get(), second.get())).containsExactlyInAnyOrder(true, false);
        }
        assertThat(members.history(id)).hasSize(2);
    }

    private UUID readyForRegistration(String firstName, String lastName) {
        var id = admissions.create(firstName, lastName, "Sintetički kandidat", "hr").id();
        admissions.decide(id, 0, Admission.Action.HR_ACCEPT_OBSERVER, "HR-1", "hr");
        admissions.decide(id, 1, Admission.Action.HR_PROPOSE_MEMBER, "HR-2", "hr");
        admissions.decide(id, 2, Admission.Action.IO_CONFIRM_MEMBER, "IO-1", "io");
        return id;
    }

    private UUID register() {
        UUID id = readyForRegistration("Probni", "Član");
        admissions.decide(id, 3, Admission.Action.REGISTER, "REG-1", "sekretar");
        return id;
    }

    private String profile(long version) {
        return "{\"version\":" + version + ",\"firstName\":\"Izmenjeni\",\"lastName\":\"Član\","
                + "\"email\":\"synthetic@example.invalid\",\"phone\":\"\",\"reference\":\"Ispravka-1\"}";
    }
}
