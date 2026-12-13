package rs.bestnis.portal.organization;

import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.time.ZoneOffset;
import java.util.List;
import java.util.UUID;
import org.springframework.http.HttpStatus;
import org.springframework.jdbc.core.simple.JdbcClient;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.transaction.annotation.Isolation;
import org.springframework.web.server.ResponseStatusException;
import static rs.bestnis.portal.organization.OrganizationPolicy.conflict;

@Service
public class OrganizationService {
    private final JdbcClient jdbc;
    private final OrganizationPolicy policy;

    public OrganizationService(JdbcClient jdbc, OrganizationPolicy policy) {
        this.jdbc = jdbc;
        this.policy = policy;
    }

    public List<Position> positions() {
        return jdbc.sql("SELECT code, board, label, department FROM organization_position ORDER BY board, code")
                .query(Position.class).list();
    }

    @Transactional(readOnly = true, isolation = Isolation.REPEATABLE_READ)
    public Profile profile(UUID memberId) {
        requireMember(memberId);
        return new Profile(mandates(memberId), jdbc.sql("""
                SELECT id, department, starts_on AS startsOn, ends_on AS endsOn,
                       approving_mandate_id AS approvingMandateId, reference, version, voided
                FROM department_membership WHERE member_id = :id ORDER BY starts_on DESC, id
                """).param("id", memberId).query(DepartmentMembership.class).list(),
                jdbc.sql("""
                SELECT entity_id AS entityId, entity_type AS entityType, version, action, actor, reference,
                       assignment_code AS assignmentCode, starts_on AS startsOn, ends_on AS endsOn, created_at AS createdAt
                FROM organization_event WHERE member_id = :id ORDER BY created_at, entity_id, version
                """).param("id", memberId).query(Event.class).list());
    }

    public List<Head> heads(String department, LocalDate on) {
        requireDateRange(on, null);
        return jdbc.sql("""
                SELECT m.id, m.member_id AS memberId, p.label, c.first_name AS firstName,
                       c.last_name AS lastName, m.starts_on AS startsOn, m.ends_on AS endsOn
                FROM organization_mandate m
                JOIN organization_position p ON p.code = m.position_code
                JOIN portal_member c ON c.id = m.member_id
                WHERE p.department = :department AND m.starts_on <= :on AND m.ends_on > :on AND NOT m.voided
                ORDER BY m.id
                """).param("department", department).param("on", on).query(Head.class).list();
    }

    @Transactional
    public Profile assignMandate(UUID memberId, String position, LocalDate start, LocalDate end,
                                 String reference, String actor) {
        policy.lock();
        policy.requireCategory(memberId, true);
        requireStartAfterRegistration(memberId, start);
        if (!end.isAfter(start)) conflict("Datum prestanka mora biti posle početka mandata.");
        requireDateRange(start, end);
        if (end.isAfter(start.plusYears(1))) conflict("Mandat ne može trajati duže od godinu dana.");
        String board = jdbc.sql("SELECT board FROM organization_position WHERE code = :code")
                .param("code", position).query(String.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.BAD_REQUEST, "Nepoznata pozicija."));
        long occupied = jdbc.sql("""
                SELECT COUNT(*) FROM organization_mandate
                WHERE position_code = :position AND starts_on < :end AND ends_on > :start AND NOT voided
                """).param("position", position).param("start", start).param("end", end).query(Long.class).single();
        if (occupied > 0) conflict("Pozicija je već popunjena u izabranom periodu.");
        long incompatible = jdbc.sql("""
                SELECT COUNT(*) FROM organization_mandate m
                JOIN organization_position p ON p.code = m.position_code
                WHERE m.member_id = :member AND m.starts_on < :end AND m.ends_on > :start AND NOT m.voided
                  AND (p.board <> :board OR :board = 'NO')
                """).param("member", memberId).param("start", start).param("end", end)
                .param("board", board).query(Long.class).single();
        if (incompatible > 0) conflict("Član ima mandat koji se ne može preklapati sa ovom dodelom.");
        UUID id = UUID.randomUUID();
        jdbc.sql("""
                INSERT INTO organization_mandate (id, member_id, position_code, starts_on, ends_on, reference)
                VALUES (:id, :member, :position, :start, :end, :reference)
                """).param("id", id).param("member", memberId).param("position", position)
                .param("start", start).param("end", end).param("reference", reference.strip()).update();
        event(id, 0, "MANDATE", memberId, "ASSIGNED", actor, reference);
        return profile(memberId);
    }

    @Transactional
    public Profile endMandate(UUID id, long version, LocalDate end, String reference, String actor) {
        policy.lock();
        var mandate = jdbc.sql("""
                SELECT member_id AS memberId, starts_on AS startsOn, ends_on AS endsOn, version, voided
                FROM organization_mandate WHERE id = :id
                """).param("id", id).query(Period.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "Mandat nije pronađen."));
        requireShortening(mandate, version, end);
        // A mandate may already be the authority for a recorded departmental appointment.
        long invalidated = jdbc.sql("""
                SELECT COUNT(*) FROM department_membership
                WHERE approving_mandate_id = :id AND starts_on >= :end AND NOT voided
                """).param("id", id).param("end", end).query(Long.class).single();
        if (invalidated > 0) conflict("Novi datum bi poništio osnov evidentirane dodele u departmanu.");
        int count = jdbc.sql("""
                UPDATE organization_mandate SET ends_on = :end, version = version + 1
                WHERE id = :id AND version = :version
                """).param("id", id).param("end", end).param("version", version).update();
        requireUpdated(count);
        event(id, version + 1, "MANDATE", mandate.memberId(), "ENDED", actor, reference);
        return profile(mandate.memberId());
    }

    @Transactional
    public Profile assignDepartment(UUID memberId, String department, LocalDate start, LocalDate end,
                                    UUID approvingMandateId, String reference, String actor) {
        policy.lock();
        policy.requireCategory(memberId, false);
        requireStartAfterRegistration(memberId, start);
        requireDateRange(start, end);
        if (end != null && !end.isAfter(start)) conflict("Datum prestanka mora biti posle početka.");
        long authority = jdbc.sql("""
                SELECT COUNT(*) FROM organization_mandate m
                JOIN organization_position p ON p.code = m.position_code
                WHERE m.id = :id AND p.department = :department AND m.starts_on <= :start
                  AND m.ends_on > :start AND NOT m.voided
                """).param("id", approvingMandateId).param("department", department)
                .param("start", start).query(Long.class).single();
        if (authority != 1) conflict("Izaberite važeći mandat odgovornog potpredsednika za početak dodele.");
        long overlap = jdbc.sql("""
                SELECT COUNT(*) FROM department_membership
                WHERE member_id = :member AND department = :department AND NOT voided
                  AND starts_on < :end AND (ends_on IS NULL OR ends_on > :start)
                """).param("member", memberId).param("department", department).param("start", start)
                .param("end", end == null ? LocalDate.of(9999, 12, 31) : end).query(Long.class).single();
        if (overlap > 0) conflict("Član već pripada ovom departmanu u izabranom periodu.");
        UUID id = UUID.randomUUID();
        jdbc.sql("""
                INSERT INTO department_membership
                (id, member_id, department, starts_on, ends_on, approving_mandate_id, reference)
                VALUES (:id, :member, :department, :start, :end, :head, :reference)
                """).param("id", id).param("member", memberId).param("department", department)
                .param("start", start).param("end", end, java.sql.Types.DATE)
                .param("head", approvingMandateId).param("reference", reference.strip()).update();
        event(id, 0, "DEPARTMENT", memberId, "ASSIGNED", actor, reference);
        return profile(memberId);
    }

    @Transactional
    public Profile endDepartment(UUID id, long version, LocalDate end, String reference, String actor) {
        policy.lock();
        var membership = jdbc.sql("""
                SELECT member_id AS memberId, starts_on AS startsOn, ends_on AS endsOn, version, voided
                FROM department_membership WHERE id = :id
                """).param("id", id).query(Period.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "Dodela nije pronađena."));
        requireShortening(membership, version, end);
        int count = jdbc.sql("""
                UPDATE department_membership SET ends_on = :end, version = version + 1
                WHERE id = :id AND version = :version
                """).param("id", id).param("end", end).param("version", version).update();
        requireUpdated(count);
        event(id, version + 1, "DEPARTMENT", membership.memberId(), "ENDED", actor, reference);
        return profile(membership.memberId());
    }

    private List<Mandate> mandates(UUID memberId) {
        return jdbc.sql("""
                SELECT m.id, m.position_code AS positionCode, p.board, p.label,
                       m.starts_on AS startsOn, m.ends_on AS endsOn, m.reference, m.version, m.voided
                FROM organization_mandate m JOIN organization_position p ON p.code = m.position_code
                WHERE m.member_id = :id ORDER BY m.starts_on DESC, m.id
                """).param("id", memberId).query(Mandate.class).list();
    }

    @Transactional
    public Profile voidAssignment(UUID id, boolean mandate, long version, String reference, String actor) {
        policy.lock();
        // Table names come only from the server's fixed choice.
        String table = mandate ? "organization_mandate" : "department_membership";
        var current = jdbc.sql("SELECT member_id AS memberId, starts_on AS startsOn, ends_on AS endsOn, version, voided FROM "
                + table + " WHERE id = :id").param("id", id).query(Period.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "Dodela nije pronađena."));
        if (current.voided() || current.version() != version) conflict("Dodela je izmenjena. Osvežite pregled.");
        if (mandate && jdbc.sql("""
                SELECT COUNT(*) FROM department_membership WHERE approving_mandate_id = :id AND NOT voided
                """).param("id", id).query(Long.class).single() > 0) {
            conflict("Mandat je osnov evidentirane dodele u departmanu. Prvo ispravite zavisne zapise.");
        }
        int count = jdbc.sql("UPDATE " + table + " SET voided = TRUE, version = version + 1 WHERE id = :id AND version = :version")
                .param("id", id).param("version", version).update();
        requireUpdated(count);
        event(id, version + 1, mandate ? "MANDATE" : "DEPARTMENT", current.memberId(), "VOIDED", actor, reference);
        return profile(current.memberId());
    }

    private void requireMember(UUID id) {
        if (jdbc.sql("SELECT COUNT(*) FROM portal_member WHERE id = :id").param("id", id)
                .query(Long.class).single() != 1) {
            throw new ResponseStatusException(HttpStatus.NOT_FOUND, "Član nije pronađen.");
        }
    }

    private void requireStartAfterRegistration(UUID id, LocalDate start) {
        var registered = jdbc.sql("SELECT registered_at FROM portal_member WHERE id = :id")
                .param("id", id).query(OffsetDateTime.class).single()
                .atZoneSameInstant(java.time.ZoneId.of("Europe/Belgrade")).toLocalDate();
        if (start.isBefore(registered)) conflict("Dodela ne može početi pre upisa člana.");
    }

    private void requireShortening(Period current, long version, LocalDate end) {
        requireDateRange(current.startsOn(), end);
        if (current.version() != version || current.voided()) conflict("Dodela je izmenjena. Osvežite pregled.");
        if (!end.isAfter(current.startsOn()) || (current.endsOn() != null && !end.isBefore(current.endsOn()))) {
            conflict("Prestanak mora biti posle početka i pre ranije evidentiranog kraja.");
        }
    }

    private void requireDateRange(LocalDate start, LocalDate end) {
        if (start.getYear() < 1 || start.getYear() > 9999
                || (end != null && (end.getYear() < 1 || end.getYear() > 9999))) {
            throw new ResponseStatusException(HttpStatus.BAD_REQUEST, "Godina mora biti između 1 i 9999.");
        }
    }

    private void requireUpdated(int count) {
        if (count != 1) conflict("Dodela je izmenjena. Osvežite pregled.");
    }

    private void event(UUID id, long version, String type, UUID memberId,
                       String action, String actor, String reference) {
        String source = type.equals("MANDATE") ? "organization_mandate" : "department_membership";
        String code = type.equals("MANDATE") ? "position_code" : "department";
        jdbc.sql("""
                INSERT INTO organization_event
                (entity_id, version, entity_type, member_id, action, actor, reference,
                 assignment_code, starts_on, ends_on, created_at)
                SELECT :id, :version, :type, :member, :action, :actor, :reference,
                """ + code + ", starts_on, ends_on, :now FROM " + source + " WHERE id = :id")
                .param("id", id).param("version", version).param("type", type)
                .param("member", memberId).param("action", action).param("actor", actor)
                .param("reference", reference.strip()).param("now", OffsetDateTime.now(ZoneOffset.UTC)).update();
    }

    public record Position(String code, String board, String label, String department) {}
    public record Mandate(UUID id, String positionCode, String board, String label,
                          LocalDate startsOn, LocalDate endsOn, String reference, long version, boolean voided) {}
    public record DepartmentMembership(UUID id, String department, LocalDate startsOn, LocalDate endsOn,
                                       UUID approvingMandateId, String reference, long version, boolean voided) {}
    public record Head(UUID id, UUID memberId, String label, String firstName, String lastName,
                       LocalDate startsOn, LocalDate endsOn) {}
    public record Event(UUID entityId, String entityType, long version, String action,
                        String actor, String reference, String assignmentCode, LocalDate startsOn,
                        LocalDate endsOn, OffsetDateTime createdAt) {}
    public record Profile(List<Mandate> mandates, List<DepartmentMembership> departments, List<Event> history) {}
    public record Period(UUID memberId, LocalDate startsOn, LocalDate endsOn, long version, boolean voided) {}
}
