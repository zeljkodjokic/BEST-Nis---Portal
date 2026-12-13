package rs.bestnis.portal.admissions;

import java.util.UUID;
import java.util.concurrent.CountDownLatch;
import java.util.concurrent.Executors;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.MediaType;
import rs.bestnis.portal.DatabaseIntegrationTest;
import org.springframework.test.web.servlet.MockMvc;
import org.springframework.test.web.servlet.setup.MockMvcBuilders;
import org.springframework.web.context.WebApplicationContext;
import static org.assertj.core.api.Assertions.*;
import static org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.*;
import static org.springframework.security.test.web.servlet.setup.SecurityMockMvcConfigurers.springSecurity;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.*;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.*;

class AdmissionFlowTest extends DatabaseIntegrationTest {
    @Autowired WebApplicationContext context;
    @Autowired AdmissionService service;
    MockMvc mvc;

    @BeforeEach
    void setUp() {
        mvc = MockMvcBuilders.webAppContextSetup(context).apply(springSecurity()).build();
        clearRecords();
    }

    @Test
    void roleAndCsrfGuardsProtectCandidateAndDecisionEndpoints() throws Exception {
        mvc.perform(get("/api/v1/admissions")).andExpect(status().isUnauthorized());
        mvc.perform(get("/api/v1/admissions").with(user("clan").roles("MEMBER")))
                .andExpect(status().isForbidden());
        mvc.perform(post("/api/v1/admissions").with(user("hr").roles("HR"))
                .contentType(MediaType.APPLICATION_JSON).content(candidate())).andExpect(status().isForbidden());
        mvc.perform(post("/api/v1/admissions").with(user("io").roles("IO")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(candidate())).andExpect(status().isForbidden());
        mvc.perform(post("/api/v1/admissions").with(user("hr").roles("HR")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(candidate())).andExpect(status().isCreated());
    }

    @Test
    void admissionCannotSkipHrOrBoardAndOnlySecretaryCanRegister() throws Exception {
        var id = service.create("Probni", "Kandidat", "Sintetički zapis", "hr").id();
        mvc.perform(post("/api/v1/admissions/{id}/io-decision", id).with(user("io").roles("IO")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(board(0))).andExpect(status().isConflict());
        service.decide(id, 0, Admission.Action.HR_ACCEPT_OBSERVER, "HR-1", "hr");
        service.decide(id, 1, Admission.Action.HR_PROPOSE_MEMBER, "HR-2", "hr");
        mvc.perform(post("/api/v1/admissions/{id}/io-decision", id).with(user("hr").roles("HR")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON).content(board(2))).andExpect(status().isForbidden());
        service.decide(id, 2, Admission.Action.IO_CONFIRM_MEMBER, "IO-1", "io");
        mvc.perform(post("/api/v1/admissions/{id}/registration", id)
                .with(user("hr").roles("HR")).with(csrf()).contentType(MediaType.APPLICATION_JSON)
                .content("{\"version\":3,\"reference\":\"Knjiga-1\"}")).andExpect(status().isForbidden());
        mvc.perform(post("/api/v1/admissions/{id}/registration", id)
                .with(user("sekretar").roles("SECRETARY")).with(csrf()).contentType(MediaType.APPLICATION_JSON)
                .content("{\"version\":3,\"reference\":\"Knjiga-1\"}")).andExpect(status().isOk());
        assertThat(service.find(id).stage()).isEqualTo(Admission.Stage.MEMBER);
        assertThat(service.history(id)).hasSize(5);
        assertThat(jdbc.sql("SELECT COUNT(*) FROM member_registration").query(Long.class).single()).isEqualTo(1);
        mvc.perform(post("/api/v1/admissions/{id}/registration", id)
                .with(user("sekretar").roles("SECRETARY")).with(csrf()).contentType(MediaType.APPLICATION_JSON)
                .content("{\"version\":3,\"reference\":\"Knjiga-1\"}")).andExpect(status().isConflict());
        assertThat(service.history(id)).hasSize(5);
    }

    @Test
    void invalidOrStaleRequestsDoNotAppendHistory() throws Exception {
        var id = service.create("Probni", "Kandidat", "Sintetički zapis", "hr").id();
        mvc.perform(post("/api/v1/admissions/{id}/hr-decision", id).with(user("hr").roles("HR")).with(csrf())
                .contentType(MediaType.APPLICATION_JSON)
                .content("{\"version\":0,\"action\":\"ACCEPT_OBSERVER\",\"reference\":\" \"}"))
                .andExpect(status().isBadRequest());
        service.decide(id, 0, Admission.Action.HR_ACCEPT_OBSERVER, "HR-1", "hr");
        assertThatThrownBy(() -> service.decide(id, 0, Admission.Action.HR_PROPOSE_MEMBER, "HR-2", "hr"))
                .isInstanceOf(org.springframework.web.server.ResponseStatusException.class);
        assertThat(service.find(id).stage()).isEqualTo(Admission.Stage.OBSERVER);
        assertThat(service.history(id)).hasSize(2);
    }

    @Test
    void concurrentDecisionsAcceptOnlyOneVersion() throws Exception {
        UUID id = service.create("Probni", "Kandidat", "Sintetički zapis", "hr").id();
        service.decide(id, 0, Admission.Action.HR_ACCEPT_OBSERVER, "HR-1", "hr");
        var gate = new CountDownLatch(1);
        try (var executor = Executors.newFixedThreadPool(2)) {
            var task = (java.util.concurrent.Callable<Boolean>) () -> {
                gate.await();
                try {
                    service.decide(id, 1, Admission.Action.HR_DECLINE_MEMBER, "HR-2", "hr");
                    return true;
                } catch (org.springframework.web.server.ResponseStatusException conflict) {
                    return false;
                }
            };
            var first = executor.submit(task);
            var second = executor.submit(task);
            gate.countDown();
            assertThat(java.util.List.of(first.get(), second.get())).containsExactlyInAnyOrder(true, false);
        }
        assertThat(service.history(id)).hasSize(3);
    }

    private String candidate() {
        return "{\"firstName\":\"Probni\",\"lastName\":\"Kandidat\",\"description\":\"Sintetički zapis\"}";
    }

    private String board(long version) {
        return "{\"version\":" + version + ",\"approved\":true,\"reference\":\"IO-1\"}";
    }
}
