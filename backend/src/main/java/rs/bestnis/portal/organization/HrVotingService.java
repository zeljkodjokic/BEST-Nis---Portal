package rs.bestnis.portal.organization;

import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.time.ZoneId;
import java.time.ZoneOffset;
import java.util.List;
import java.util.UUID;
import org.springframework.http.HttpStatus;
import org.springframework.jdbc.core.simple.JdbcClient;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Isolation;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.web.server.ResponseStatusException;
import static rs.bestnis.portal.organization.OrganizationPolicy.conflict;

@Service
public class HrVotingService {
    private final JdbcClient jdbc;
    private final OrganizationPolicy policy;

    public HrVotingService(JdbcClient jdbc, OrganizationPolicy policy) {
        this.jdbc = jdbc;
        this.policy = policy;
    }

    @Transactional(readOnly = true, isolation = Isolation.REPEATABLE_READ)
    public Profile profile(UUID memberId) {
        String category = jdbc.sql("SELECT category FROM portal_member WHERE id = :id")
                .param("id", memberId).query(String.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "Član nije pronađen."));
        LocalDate today = LocalDate.now(ZoneId.of("Europe/Belgrade"));
        var grants = jdbc.sql("""
                SELECT e.id, e.department_membership_id AS departmentMembershipId,
                       e.starts_on AS startsOn, e.ends_on AS endsOn, e.reference, e.version, e.voided,
                       d.starts_on AS membershipStartsOn, d.ends_on AS membershipEndsOn,
                       d.voided AS membershipVoided
                FROM hr_voting_entitlement e JOIN department_membership d ON d.id = e.department_membership_id
                WHERE d.member_id = :member ORDER BY e.starts_on DESC, e.id
                """).param("member", memberId).query(GrantRow.class).list().stream()
                .map(row -> entitlement(row, category, today)).toList();
        var history = jdbc.sql("""
                SELECT h.entity_id AS entityId, h.version, h.action, h.actor, h.reference,
                       h.starts_on AS startsOn, h.ends_on AS endsOn, h.created_at AS createdAt
                FROM hr_voting_event h JOIN hr_voting_entitlement e ON e.id = h.entity_id
                JOIN department_membership d ON d.id = e.department_membership_id
                WHERE d.member_id = :member ORDER BY h.created_at, h.entity_id, h.version
                """).param("member", memberId).query(Event.class).list();
        boolean active = grants.stream().anyMatch(grant -> grant.status().equals("ACTIVE"));
        return new Profile(today, active, active && category.equals("REGULAR"), grants, history);
    }

    @Transactional
    public Profile grant(UUID memberId, UUID membershipId, LocalDate start, LocalDate end,
                         String reference, String actor) {
        policy.lock();
        policy.requireCategory(memberId, false);
        requireDates(start, end);
        var membership = jdbc.sql("""
                SELECT starts_on AS startsOn, ends_on AS endsOn, voided
                FROM department_membership WHERE id = :id AND member_id = :member AND department = 'HR'
                """).param("id", membershipId).param("member", memberId).query(Membership.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.CONFLICT, "Izaberite HR dodelu ovog člana."));
        if (membership.voided() || start.isBefore(membership.startsOn())
                || (membership.endsOn() != null && (!start.isBefore(membership.endsOn())
                    || end == null || end.isAfter(membership.endsOn())))) {
            conflict("Period prava mora biti unutar važeće HR dodele. Za ograničenu dodelu unesite i kraj prava.");
        }
        long overlap = jdbc.sql("""
                SELECT COUNT(*) FROM hr_voting_entitlement
                WHERE department_membership_id = :membership AND NOT voided
                  AND (:end IS NULL OR starts_on < :end) AND (ends_on IS NULL OR ends_on > :start)
                """).param("membership", membershipId).param("start", start)
                .param("end", end, java.sql.Types.DATE).query(Long.class).single();
        if (overlap > 0) conflict("HR pravo glasa je već evidentirano u izabranom periodu.");
        UUID id = UUID.randomUUID();
        jdbc.sql("""
                INSERT INTO hr_voting_entitlement (id, department_membership_id, starts_on, ends_on, reference)
                VALUES (:id, :membership, :start, :end, :reference)
                """).param("id", id).param("membership", membershipId).param("start", start)
                .param("end", end, java.sql.Types.DATE).param("reference", reference.strip()).update();
        event(id, 0, "GRANTED", reference, actor);
        return profile(memberId);
    }

    @Transactional
    public Profile end(UUID id, long version, LocalDate end, String reference, String actor) {
        policy.lock();
        var current = current(id, version);
        requireDates(current.startsOn(), end);
        if (current.endsOn() != null && !end.isBefore(current.endsOn())) {
            conflict("Prestanak mora biti pre ranije evidentiranog kraja prava.");
        }
        requireUpdated(jdbc.sql("""
                UPDATE hr_voting_entitlement SET ends_on = :end, version = version + 1
                WHERE id = :id AND version = :version AND NOT voided
                """).param("id", id).param("version", version).param("end", end).update());
        event(id, version + 1, "ENDED", reference, actor);
        return profile(current.memberId());
    }

    @Transactional
    public Profile voidGrant(UUID id, long version, String reference, String actor) {
        policy.lock();
        var current = current(id, version);
        requireUpdated(jdbc.sql("""
                UPDATE hr_voting_entitlement SET voided = TRUE, version = version + 1
                WHERE id = :id AND version = :version AND NOT voided
                """).param("id", id).param("version", version).update());
        event(id, version + 1, "VOIDED", reference, actor);
        return profile(current.memberId());
    }

    private Current current(UUID id, long version) {
        var current = jdbc.sql("""
                SELECT d.member_id AS memberId, e.starts_on AS startsOn, e.ends_on AS endsOn, e.version, e.voided
                FROM hr_voting_entitlement e JOIN department_membership d ON d.id = e.department_membership_id
                WHERE e.id = :id
                """).param("id", id).query(Current.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "HR pravo glasa nije pronađeno."));
        if (current.voided() || current.version() != version) conflict("Pravo je izmenjeno. Osvežite pregled.");
        return current;
    }

    private Entitlement entitlement(GrantRow row, String category, LocalDate today) {
        LocalDate effectiveEnd = row.endsOn();
        if (row.membershipEndsOn() != null && (effectiveEnd == null || row.membershipEndsOn().isBefore(effectiveEnd))) {
            effectiveEnd = row.membershipEndsOn();
        }
        String status;
        if (row.voided()) status = "VOIDED";
        else if (row.membershipVoided()) status = "MEMBERSHIP_VOIDED";
        else if (effectiveEnd != null && !effectiveEnd.isAfter(row.startsOn())) status = "OUTSIDE_MEMBERSHIP";
        else if (effectiveEnd != null && !today.isBefore(effectiveEnd)) status = "ENDED";
        else if (today.isBefore(row.startsOn())) status = "SCHEDULED";
        else if (!category.equals("YOUNG") && !category.equals("REGULAR")) status = "INELIGIBLE_CATEGORY";
        else status = "ACTIVE";
        return new Entitlement(row.id(), row.departmentMembershipId(), row.startsOn(), row.endsOn(),
                effectiveEnd, row.reference(), row.version(), row.voided(), status);
    }

    private void requireDates(LocalDate start, LocalDate end) {
        if (start.getYear() < 1 || start.getYear() > 9999
                || (end != null && (end.getYear() < 1 || end.getYear() > 9999))) {
            throw new ResponseStatusException(HttpStatus.BAD_REQUEST, "Godina mora biti između 1 i 9999.");
        }
        if (end != null && !end.isAfter(start)) conflict("Prestanak prava mora biti posle početka.");
    }

    private void requireUpdated(int count) {
        if (count != 1) conflict("Pravo je izmenjeno. Osvežite pregled.");
    }

    private void event(UUID id, long version, String action, String reference, String actor) {
        jdbc.sql("""
                INSERT INTO hr_voting_event (entity_id, version, action, actor, reference, starts_on, ends_on, created_at)
                SELECT id, :version, :action, :actor, :reference, starts_on, ends_on, :now
                FROM hr_voting_entitlement WHERE id = :id
                """).param("id", id).param("version", version).param("action", action).param("actor", actor)
                .param("reference", reference.strip()).param("now", OffsetDateTime.now(ZoneOffset.UTC)).update();
    }

    public record Entitlement(UUID id, UUID departmentMembershipId, LocalDate startsOn, LocalDate endsOn,
                              LocalDate effectiveEndsOn, String reference, long version, boolean voided, String status) {}
    public record Event(UUID entityId, long version, String action, String actor, String reference,
                        LocalDate startsOn, LocalDate endsOn, OffsetDateTime createdAt) {}
    public record Profile(LocalDate asOf, boolean hasVotingRight, boolean eligibleForAdmission,
                          List<Entitlement> entitlements, List<Event> history) {}
    private record Membership(LocalDate startsOn, LocalDate endsOn, boolean voided) {}
    private record Current(UUID memberId, LocalDate startsOn, LocalDate endsOn, long version, boolean voided) {}
    private record GrantRow(UUID id, UUID departmentMembershipId, LocalDate startsOn, LocalDate endsOn,
                            String reference, long version, boolean voided, LocalDate membershipStartsOn,
                            LocalDate membershipEndsOn, boolean membershipVoided) {}
}
