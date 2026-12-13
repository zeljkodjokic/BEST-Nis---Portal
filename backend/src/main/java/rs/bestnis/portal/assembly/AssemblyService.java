package rs.bestnis.portal.assembly;

import java.time.OffsetDateTime;
import java.time.ZoneOffset;
import java.util.List;
import java.util.UUID;
import org.springframework.http.HttpStatus;
import org.springframework.jdbc.core.simple.JdbcClient;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.web.server.ResponseStatusException;

@Service
public class AssemblyService {
    private final JdbcClient jdbc;

    public AssemblyService(JdbcClient jdbc) { this.jdbc = jdbc; }

    @Transactional
    public Meeting create(AssemblyController.CreateInput input, String actor) {
        if (!input.scheduledAt().isAfter(OffsetDateTime.now(ZoneOffset.UTC))) {
            throw new ResponseStatusException(HttpStatus.BAD_REQUEST, "Datum sednice mora biti u budućnosti.");
        }
        UUID id = UUID.randomUUID();
        jdbc.sql("""
                INSERT INTO assembly_meeting
                  (id, title, meeting_type, scheduled_at, location, status, created_by, created_at)
                VALUES (:id, :title, :type, :scheduled, :location, 'DRAFT', :actor, :now)
                """)
                .param("id", id).param("title", input.title().strip()).param("type", input.type().name())
                .param("scheduled", input.scheduledAt()).param("location", input.location().strip())
                .param("actor", actor).param("now", OffsetDateTime.now(ZoneOffset.UTC)).update();
        return get(id, actor);
    }

    @Transactional
    public Meeting update(UUID id, AssemblyController.UpdateInput input, String actor) {
        MeetingRow meeting = rowForUpdate(id);
        requireOwner(meeting, actor);
        requireDraft(meeting);
        if (meeting.version() != input.version()) conflict("Sednica je već izmenjena. Osvežite pregled.");
        if (!input.scheduledAt().isAfter(OffsetDateTime.now(ZoneOffset.UTC))) {
            throw new ResponseStatusException(HttpStatus.BAD_REQUEST, "Datum sednice mora biti u budućnosti.");
        }
        int updated = jdbc.sql("""
                UPDATE assembly_meeting SET title=:title,meeting_type=:type,scheduled_at=:scheduled,location=:location,
                    version=version+1 WHERE id=:id AND status='DRAFT' AND version=:version
                """)
                .param("title", input.title().strip()).param("type", input.type().name())
                .param("scheduled", input.scheduledAt()).param("location", input.location().strip())
                .param("id", id).param("version", input.version()).update();
        if (updated != 1) conflict("Sednica je već izmenjena. Osvežite pregled.");
        return get(id, actor);
    }

    @Transactional
    public Meeting addAgendaItem(UUID id, AssemblyController.AgendaInput input, String actor) {
        MeetingRow meeting = rowForUpdate(id);
        requireOwner(meeting, actor);
        requireDraft(meeting);
        Integer position = jdbc.sql("SELECT COALESCE(MAX(position) + 1, 0) FROM assembly_agenda_item WHERE meeting_id=:id")
                .param("id", id).query(Integer.class).single();
        jdbc.sql("""
                INSERT INTO assembly_agenda_item
                  (id, meeting_id, position, title, description, created_by, created_at)
                VALUES (:item, :meeting, :position, :title, :description, :actor, :now)
                """)
                .param("item", UUID.randomUUID()).param("meeting", id).param("position", position)
                .param("title", input.title().strip()).param("description", input.description().strip())
                .param("actor", actor).param("now", OffsetDateTime.now(ZoneOffset.UTC)).update();
        incrementVersion(id);
        return get(id, actor);
    }

    @Transactional
    public Meeting updateAgendaItem(UUID id, UUID itemId, AssemblyController.AgendaInput input, String actor) {
        MeetingRow meeting = rowForUpdate(id);
        requireOwner(meeting, actor);
        requireDraft(meeting);
        int updated = jdbc.sql("""
                UPDATE assembly_agenda_item SET title=:title,description=:description
                WHERE id=:item AND meeting_id=:meeting
                """)
                .param("title", input.title().strip()).param("description", input.description().strip())
                .param("item", itemId).param("meeting", id).update();
        if (updated != 1) throw new ResponseStatusException(HttpStatus.NOT_FOUND, "Tačka dnevnog reda nije pronađena.");
        incrementVersion(id);
        return get(id, actor);
    }

    @Transactional
    public Meeting deleteAgendaItem(UUID id, UUID itemId, String actor) {
        MeetingRow meeting = rowForUpdate(id);
        requireOwner(meeting, actor);
        requireDraft(meeting);
        int deleted = jdbc.sql("DELETE FROM assembly_agenda_item WHERE id=:item AND meeting_id=:meeting")
                .param("item", itemId).param("meeting", id).update();
        if (deleted != 1) throw new ResponseStatusException(HttpStatus.NOT_FOUND, "Tačka dnevnog reda nije pronađena.");
        incrementVersion(id);
        return get(id, actor);
    }

    @Transactional
    public Meeting announce(UUID id, AssemblyController.AnnounceInput input, String actor) {
        MeetingRow meeting = rowForUpdate(id);
        requireOwner(meeting, actor);
        requireDraft(meeting);
        if (!meeting.scheduledAt().isAfter(OffsetDateTime.now(ZoneOffset.UTC))) {
            conflict("Sednica čiji je termin prošao ne može se objaviti.");
        }
        if (agenda(id).isEmpty()) conflict("Dodajte najmanje jednu tačku dnevnog reda pre objave poziva.");
        jdbc.sql("UPDATE assembly_meeting SET status='ANNOUNCED', notice_reference=:reference,version=version+1 WHERE id=:id AND status='DRAFT'")
                .param("reference", input.noticeReference().strip()).param("id", id).update();
        return get(id, actor);
    }

    @Transactional
    public Meeting cancel(UUID id, AssemblyController.CancelInput input, String actor) {
        MeetingRow meeting = rowForUpdate(id);
        requireOwner(meeting, actor);
        if (!List.of("DRAFT", "ANNOUNCED").contains(meeting.status())) conflict("Sednicu više nije moguće otkazati.");
        jdbc.sql("UPDATE assembly_meeting SET status='CANCELLED', cancellation_reference=:reference,version=version+1 WHERE id=:id")
                .param("reference", input.reference().strip()).param("id", id).update();
        return get(id, actor);
    }

    public List<MeetingSummary> list(String actor) {
        return jdbc.sql("""
                SELECT id,title,meeting_type AS type,scheduled_at AS scheduledAt,status
                FROM assembly_meeting
                WHERE status IN ('ANNOUNCED','CANCELLED','COMPLETED') OR created_by=:actor
                ORDER BY scheduled_at DESC,id
                """).param("actor", actor).query(MeetingSummary.class).list();
    }

    public Meeting get(UUID id, String actor) {
        MeetingRow meeting = row(id);
        if (!meeting.createdBy().equals(actor) && meeting.status().equals("DRAFT")) forbidden();
        return new Meeting(meeting.id(), meeting.title(), meeting.type(), meeting.scheduledAt(), meeting.location(),
                meeting.status(), meeting.noticeReference(), meeting.cancellationReference(), meeting.createdBy(),
                meeting.version(), meeting.createdBy().equals(actor), agenda(id));
    }

    private MeetingRow row(UUID id) {
        return findMeeting(id, false);
    }

    private MeetingRow rowForUpdate(UUID id) {
        return findMeeting(id, true);
    }

    private MeetingRow findMeeting(UUID id, boolean lock) {
        String sql = """
                SELECT id,title,meeting_type AS type,scheduled_at AS scheduledAt,location,status,
                       notice_reference AS noticeReference,cancellation_reference AS cancellationReference,
                       created_by AS createdBy,version
                FROM assembly_meeting WHERE id=:id
                """ + (lock ? " FOR UPDATE" : "");
        return jdbc.sql(sql).param("id", id).query(MeetingRow.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "Sednica nije pronađena."));
    }

    private void incrementVersion(UUID id) {
        jdbc.sql("UPDATE assembly_meeting SET version=version+1 WHERE id=:id").param("id", id).update();
    }

    private List<AgendaItem> agenda(UUID id) {
        return jdbc.sql("""
                SELECT id,position,title,description,created_by AS createdBy,created_at AS createdAt
                FROM assembly_agenda_item WHERE meeting_id=:id ORDER BY position
                """).param("id", id).query(AgendaItem.class).list();
    }

    private static void requireOwner(MeetingRow meeting, String actor) {
        if (!meeting.createdBy().equals(actor)) forbidden();
    }
    private static void requireDraft(MeetingRow meeting) {
        if (!meeting.status().equals("DRAFT")) conflict("Menjanje je dozvoljeno samo dok je sednica u nacrtu.");
    }
    private static void forbidden() {
        throw new ResponseStatusException(HttpStatus.FORBIDDEN, "Nemate pristup ovoj sednici.");
    }
    private static void conflict(String detail) { throw new ResponseStatusException(HttpStatus.CONFLICT, detail); }

    public record MeetingSummary(UUID id, String title, String type, OffsetDateTime scheduledAt, String status) {}
    public record AgendaItem(UUID id, int position, String title, String description, String createdBy, OffsetDateTime createdAt) {}
    public record Meeting(UUID id, String title, String type, OffsetDateTime scheduledAt, String location,
                          String status, String noticeReference, String cancellationReference, String createdBy,
                          long version, boolean creator, List<AgendaItem> agenda) {}
    private record MeetingRow(UUID id, String title, String type, OffsetDateTime scheduledAt, String location,
                              String status, String noticeReference, String cancellationReference,
                              String createdBy, long version) {}
}
