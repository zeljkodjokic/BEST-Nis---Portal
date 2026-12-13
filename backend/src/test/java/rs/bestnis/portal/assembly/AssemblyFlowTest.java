package rs.bestnis.portal.assembly;

import java.time.OffsetDateTime;
import java.time.ZoneOffset;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.MediaType;
import org.springframework.test.web.servlet.MockMvc;
import org.springframework.test.web.servlet.setup.MockMvcBuilders;
import org.springframework.web.context.WebApplicationContext;
import org.springframework.web.server.ResponseStatusException;
import rs.bestnis.portal.DatabaseIntegrationTest;
import static org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.*;
import static org.springframework.security.test.web.servlet.setup.SecurityMockMvcConfigurers.springSecurity;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.post;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.status;
import static org.assertj.core.api.Assertions.*;

class AssemblyFlowTest extends DatabaseIntegrationTest {
    @Autowired AssemblyService assembly;
    @Autowired WebApplicationContext context;
    MockMvc mvc;

    @BeforeEach void setup() { clearRecords(); mvc = MockMvcBuilders.webAppContextSetup(context).apply(springSecurity()).build(); }

    @Test void onlyIoOrSecretaryCanCreateMeetingsOverHttp() throws Exception {
        String body = """
                {"title":"Redovna sednica","type":"ORDINARY","scheduledAt":"%s","location":"Sala"}
                """.formatted(OffsetDateTime.now(ZoneOffset.UTC).plusDays(4));
        mvc.perform(post("/api/v1/assembly/meetings").with(user("hr").roles("HR")).with(csrf())
                        .contentType(MediaType.APPLICATION_JSON).content(body))
                .andExpect(status().isForbidden());
        mvc.perform(post("/api/v1/assembly/meetings").with(user("io").roles("IO")).with(csrf())
                        .contentType(MediaType.APPLICATION_JSON).content(body))
                .andExpect(status().isCreated());
    }

    @Test void meetingCanBeDraftedAndAnnouncedWithLockedAgenda() {
        var meeting = assembly.create(new AssemblyController.CreateInput("Redovna sednica", AssemblyController.MeetingType.ORDINARY,
                OffsetDateTime.now(ZoneOffset.UTC).plusDays(10), "Sala BEST"), "sekretar");
        assertThat(meeting.status()).isEqualTo("DRAFT");
        assertThatThrownBy(() -> assembly.get(meeting.id(), "io"))
                .isInstanceOf(ResponseStatusException.class)
                .extracting("statusCode").isEqualTo(org.springframework.http.HttpStatus.FORBIDDEN);
        assertThatThrownBy(() -> assembly.announce(meeting.id(), new AssemblyController.AnnounceInput("POZIV-1"), "sekretar"))
                .isInstanceOf(ResponseStatusException.class)
                .extracting("statusCode").isEqualTo(org.springframework.http.HttpStatus.CONFLICT);

        assembly.addAgendaItem(meeting.id(), new AssemblyController.AgendaInput("Usvajanje dnevnog reda", "Predlog dnevnog reda"), "sekretar");
        var withSecondItem = assembly.addAgendaItem(meeting.id(), new AssemblyController.AgendaInput("Izveštaji", "Izveštaj IO i NO"), "sekretar");
        assertThat(withSecondItem.agenda()).extracting(AssemblyService.AgendaItem::position).containsExactly(0, 1);

        var announced = assembly.announce(meeting.id(), new AssemblyController.AnnounceInput("POZIV-1"), "sekretar");
        assertThat(announced.status()).isEqualTo("ANNOUNCED");
        assertThat(announced.noticeReference()).isEqualTo("POZIV-1");
        assertThat(announced.creator()).isTrue();
        var memberView = assembly.get(meeting.id(), "povezani-clan");
        assertThat(memberView.creator()).isFalse();
        assertThat(memberView.agenda()).hasSize(2);
        assertThatThrownBy(() -> assembly.addAgendaItem(meeting.id(), new AssemblyController.AgendaInput("Naknadno", ""), "sekretar"))
                .isInstanceOf(ResponseStatusException.class)
                .extracting("statusCode").isEqualTo(org.springframework.http.HttpStatus.CONFLICT);
    }

    @Test void cancellationRequiresReferenceAndPreservesThePublishedNotice() {
        var meeting = assembly.create(new AssemblyController.CreateInput("Vanredna sednica", AssemblyController.MeetingType.EXTRAORDINARY,
                OffsetDateTime.now(ZoneOffset.UTC).plusDays(3), "Online"), "io");
        assembly.addAgendaItem(meeting.id(), new AssemblyController.AgendaInput("Hitna tačka", ""), "io");
        assembly.announce(meeting.id(), new AssemblyController.AnnounceInput("POZIV-2"), "io");
        var cancelled = assembly.cancel(meeting.id(), new AssemblyController.CancelInput("OTKAZ-2"), "io");
        assertThat(cancelled.status()).isEqualTo("CANCELLED");
        assertThat(cancelled.noticeReference()).isEqualTo("POZIV-2");
        assertThat(cancelled.cancellationReference()).isEqualTo("OTKAZ-2");
        assertThat(assembly.list("clan")).extracting(AssemblyService.MeetingSummary::status).contains("CANCELLED");
    }
}
