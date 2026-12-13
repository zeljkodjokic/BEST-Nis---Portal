package rs.bestnis.portal.admissions;

import java.time.OffsetDateTime;
import java.time.ZoneOffset;
import java.util.List;
import java.util.UUID;
import org.springframework.http.HttpStatus;
import org.springframework.jdbc.core.simple.JdbcClient;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.web.server.ResponseStatusException;
import rs.bestnis.portal.members.MemberService;
import static rs.bestnis.portal.admissions.Admission.*;

@Service
public class AdmissionService {
    private final JdbcClient jdbc;
    private final MemberService members;

    public AdmissionService(JdbcClient jdbc, MemberService members) {
        this.jdbc = jdbc;
        this.members = members;
    }

    public List<Admission> list(int page) {
        return jdbc.sql("""
                SELECT id, first_name AS firstName, last_name AS lastName, description,
                       stage, version, created_at AS createdAt
                FROM admission ORDER BY created_at DESC, id LIMIT 50 OFFSET :offset
                """).param("offset", (long) page * 50).query(Admission.class).list();
    }

    public Admission find(UUID id) {
        return jdbc.sql("""
                SELECT id, first_name AS firstName, last_name AS lastName, description,
                       stage, version, created_at AS createdAt FROM admission WHERE id = :id
                """).param("id", id).query(Admission.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "Predmet nije pronađen."));
    }

    @Transactional
    public Admission create(String firstName, String lastName, String description, String actor) {
        var id = UUID.randomUUID();
        var now = OffsetDateTime.now(ZoneOffset.UTC);
        jdbc.sql("""
                INSERT INTO admission (id, first_name, last_name, description, stage, version, created_at)
                VALUES (:id, :firstName, :lastName, :description, 'APPLICANT', 0, :now)
                """).param("id", id).param("firstName", firstName.strip()).param("lastName", lastName.strip())
                .param("description", description.strip()).param("now", now).update();
        event(id, 0, "CREATED", actor, "Evidencija kandidata", now);
        return find(id);
    }

    @Transactional
    public Admission decide(UUID id, long version, Action action, String reference, String actor) {
        var current = find(id);
        if (current.version() != version) {
            throw new ResponseStatusException(HttpStatus.CONFLICT, "Predmet je izmenjen. Osvežite pregled.");
        }
        var next = switch (action) {
            case HR_ACCEPT_OBSERVER -> transition(current.stage(), Stage.APPLICANT, Stage.OBSERVER);
            case HR_REJECT_OBSERVER -> transition(current.stage(), Stage.APPLICANT, Stage.REJECTED);
            case HR_PROPOSE_MEMBER -> transition(current.stage(), Stage.OBSERVER, Stage.IO_PENDING);
            case HR_DECLINE_MEMBER -> transition(current.stage(), Stage.OBSERVER, Stage.OBSERVER);
            case IO_CONFIRM_MEMBER -> transition(current.stage(), Stage.IO_PENDING, Stage.READY_FOR_REGISTER);
            case IO_DECLINE_MEMBER -> transition(current.stage(), Stage.IO_PENDING, Stage.OBSERVER);
            case REGISTER -> transition(current.stage(), Stage.READY_FOR_REGISTER, Stage.MEMBER);
        };
        var now = OffsetDateTime.now(ZoneOffset.UTC);
        int updated = jdbc.sql("""
                UPDATE admission SET stage = :stage, version = version + 1
                WHERE id = :id AND version = :version
                """).param("stage", next.name()).param("id", id).param("version", version).update();
        if (updated != 1) {
            throw new ResponseStatusException(HttpStatus.CONFLICT, "Predmet je izmenjen. Osvežite pregled.");
        }
        event(id, version + 1, action.name(), actor, reference.strip(), now);
        if (action == Action.REGISTER) {
            jdbc.sql("""
                    INSERT INTO member_registration
                    (admission_id, registered_at, registered_by, decision_reference)
                    VALUES (:id, :now, :actor, :reference)
                    """).param("id", id).param("now", now).param("actor", actor)
                    .param("reference", reference.strip()).update();
            members.register(id, current.firstName(), current.lastName(), now, actor, reference.strip());
        }
        return find(id);
    }

    public List<Event> history(UUID id) {
        find(id);
        return jdbc.sql("""
                SELECT version, action, actor, decision_reference AS decisionReference, created_at AS createdAt
                FROM admission_event WHERE admission_id = :id ORDER BY version
                """).param("id", id).query(Event.class).list();
    }

    private Stage transition(Stage actual, Stage expected, Stage next) {
        if (actual != expected) {
            throw new ResponseStatusException(HttpStatus.CONFLICT, "Radnja nije dozvoljena u ovom koraku.");
        }
        return next;
    }

    private void event(UUID id, long version, String action, String actor, String reference, OffsetDateTime now) {
        jdbc.sql("""
                INSERT INTO admission_event
                (id, admission_id, version, action, actor, decision_reference, created_at)
                VALUES (:eventId, :id, :version, :action, :actor, :reference, :now)
                """).param("eventId", UUID.randomUUID()).param("id", id).param("version", version)
                .param("action", action).param("actor", actor).param("reference", reference).param("now", now).update();
    }

    public record Event(long version, String action, String actor,
                        String decisionReference, OffsetDateTime createdAt) {}
}
