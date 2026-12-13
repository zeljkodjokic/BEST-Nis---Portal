package rs.bestnis.portal.accounts;

import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.*;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.*;
import static org.assertj.core.api.Assertions.assertThat;

import java.time.LocalDate;
import java.util.UUID;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.MediaType;
import org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors;
import org.springframework.test.web.servlet.MockMvc;
import org.springframework.test.web.servlet.setup.MockMvcBuilders;
import org.springframework.web.context.WebApplicationContext;
import static org.springframework.security.test.web.servlet.setup.SecurityMockMvcConfigurers.springSecurity;
import rs.bestnis.portal.DatabaseIntegrationTest;
import rs.bestnis.portal.admissions.Admission;
import rs.bestnis.portal.admissions.AdmissionService;
import rs.bestnis.portal.members.Member;
import rs.bestnis.portal.members.MemberService;
import rs.bestnis.portal.organization.OrganizationService;

class AccountLinkFlowTest extends DatabaseIntegrationTest {
    @Autowired WebApplicationContext context;
    MockMvc mvc;
    @Autowired AccountLinkService accounts;
    @Autowired AdmissionService admissions;
    @Autowired MemberService members;
    @Autowired OrganizationService organization;

    @BeforeEach void clean() {
        clearRecords();
        mvc = MockMvcBuilders.webAppContextSetup(context).apply(springSecurity()).build();
    }

    @Test void linkIsUniqueAuditedAndDerivesCurrentAuthorities() throws Exception {
        UUID head = member("IT", true);
        UUID target = member("HR Target", false);
        var today = LocalDate.now(java.time.ZoneId.of("Europe/Belgrade"));
        var mandate = organization.assignMandate(head, "VP_HR", today, today.plusMonths(6), "SK-1", "sekretar")
                .mandates().getFirst();
        organization.assignDepartment(target, "HR", today, null, mandate.id(), "HR-1", "sekretar");

        var invitation = accounts.invite(target, "IT-INVITE-1", "sekretar");
        assertThat(invitation.token()).hasSize(43);
        mvc.perform(post("/api/v1/members/{id}/account-link/invitation", target)
                        .with(SecurityMockMvcRequestPostProcessors.user("hr").roles("HR"))
                        .with(SecurityMockMvcRequestPostProcessors.csrf()).contentType(MediaType.APPLICATION_JSON)
                        .content("{\"reference\":\"HR-NOT-ALLOWED\"}"))
                .andExpect(status().isForbidden());
        mvc.perform(post("/api/v1/session/member-link/claim")
                        .with(SecurityMockMvcRequestPostProcessors.user("hr-linked").roles("MEMBER"))
                        .with(SecurityMockMvcRequestPostProcessors.csrf()).contentType(MediaType.APPLICATION_JSON)
                        .content("{\"invitation\":\"" + invitation.token() + "\"}"))
                .andExpect(status().isForbidden());
        accounts.claim(invitation.token(), "dev", "hr-linked");
        org.assertj.core.api.Assertions.assertThatThrownBy(() ->
                accounts.claim(invitation.token(), "dev", "hr-linked"))
                .isInstanceOf(org.springframework.web.server.ResponseStatusException.class);

        mvc.perform(get("/api/v1/members/{id}/account-link", target)
                        .with(SecurityMockMvcRequestPostProcessors.user("sekretar").roles("SECRETARY"))
                )
                .andExpect(status().isOk()).andExpect(jsonPath("$.identity.subject").value("hr-linked"));

        mvc.perform(get("/api/v1/session")
                        .with(SecurityMockMvcRequestPostProcessors.user("hr-linked").roles("OTHER")))
                .andExpect(status().isOk()).andExpect(jsonPath("$.authorities").value(org.hamcrest.Matchers.hasItem("ROLE_HR")))
                .andExpect(jsonPath("$.authorities").value(org.hamcrest.Matchers.hasItem("ROLE_MEMBER")))
                .andExpect(jsonPath("$.authorities").value(org.hamcrest.Matchers.not(org.hamcrest.Matchers.hasItem("ROLE_OTHER"))));

        mvc.perform(get("/api/v1/members").with(SecurityMockMvcRequestPostProcessors.user("hr-linked").roles("OTHER")))
                .andExpect(status().isOk());
        mvc.perform(post("/api/v1/members/{id}/account-link/invitation", target)
                        .with(SecurityMockMvcRequestPostProcessors.user("sekretar").roles("SECRETARY"))
                        .with(SecurityMockMvcRequestPostProcessors.csrf()).contentType(MediaType.APPLICATION_JSON)
                        .content("""
                                {"reference":"DUPLICATE"}
                                """))
                .andExpect(status().isConflict());

        assertThat(accounts.get(target).history()).hasSize(1);
        assertThat(accounts.authorities("dev", "hr-linked")).contains("ROLE_HR");
        UUID another = member("Another", false);
        org.assertj.core.api.Assertions.assertThatThrownBy(() ->
                accounts.link(another, "dev", "hr-linked", "duplicate", "sekretar"))
                .isInstanceOf(org.springframework.web.server.ResponseStatusException.class);
    }

    @Test void memberCanBeUnlinkedAndAuditSurvives() {
        UUID target = member("Linked", false);
        accounts.link(target, "https://identity.example/realms/best", "opaque-subject", "INV-2", "it");
        var result = accounts.unlink(target, "OFFBOARD-2", "it");
        assertThat(result.identity()).isNull();
        assertThat(result.history()).extracting(AccountLinkService.Event::action).containsExactly("LINKED", "UNLINKED");
        assertThat(accounts.authorities("https://identity.example/realms/best", "opaque-subject")).isEmpty();
    }

    private UUID member(String name, boolean regular) {
        UUID id = admissions.create(name, "Test", "Synthetic", "hr").id();
        admissions.decide(id, 0, Admission.Action.HR_ACCEPT_OBSERVER, "HR-1", "hr");
        admissions.decide(id, 1, Admission.Action.HR_PROPOSE_MEMBER, "HR-2", "hr");
        admissions.decide(id, 2, Admission.Action.IO_CONFIRM_MEMBER, "IO-1", "io");
        admissions.decide(id, 3, Admission.Action.REGISTER, "REG-1", "sekretar");
        if (regular) members.changeCategory(id, 0, Member.Category.REGULAR, "TEST", "test");
        return id;
    }
}
