package rs.bestnis.portal.organization;

import java.time.LocalDate;
import java.time.ZoneId;
import java.util.UUID;
import org.springframework.http.HttpStatus;
import org.springframework.jdbc.core.simple.JdbcClient;
import org.springframework.stereotype.Component;
import org.springframework.web.server.ResponseStatusException;
import org.springframework.transaction.annotation.Propagation;
import org.springframework.transaction.annotation.Transactional;

@Component
public class OrganizationPolicy {
    private final JdbcClient jdbc;
    public OrganizationPolicy(JdbcClient jdbc) { this.jdbc = jdbc; }

    // All changes affecting eligibility share this transaction-scoped database lock.
    @Transactional(propagation = Propagation.MANDATORY)
    public void lock() {
        jdbc.sql("SELECT id FROM organization_guard WHERE id = 1 FOR UPDATE").query(Integer.class).single();
    }

    public void requireCategory(UUID memberId, boolean regularOnly) {
        String category = jdbc.sql("SELECT category FROM portal_member WHERE id = :id")
                .param("id", memberId).query(String.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "Član nije pronađen."));
        boolean eligible = category.equals("REGULAR") || (!regularOnly && category.equals("YOUNG"));
        if (!eligible) conflict(regularOnly ? "Za mandat je potreban redovni član." : "Potreban je mladi ili redovni član.");
    }

    public void validateCategoryChange(UUID memberId, String category) {
        LocalDate today = LocalDate.now(ZoneId.of("Europe/Belgrade"));
        if (!category.equals("REGULAR") && jdbc.sql("""
                SELECT COUNT(*) FROM organization_mandate
                WHERE member_id = :id AND ends_on > :today AND NOT voided
                """).param("id", memberId).param("today", today).query(Long.class).single() > 0) {
            conflict("Prvo evidentirajte prestanak važećih i budućih mandata.");
        }
        if (!category.equals("REGULAR") && !category.equals("YOUNG") && jdbc.sql("""
                SELECT COUNT(*) FROM department_membership
                WHERE member_id = :id AND (ends_on IS NULL OR ends_on > :today) AND NOT voided
                """).param("id", memberId).param("today", today).query(Long.class).single() > 0) {
            conflict("Prvo evidentirajte prestanak članstva u departmanima.");
        }
    }

    static void conflict(String message) { throw new ResponseStatusException(HttpStatus.CONFLICT, message); }
}
