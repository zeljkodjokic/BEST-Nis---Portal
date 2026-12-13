package rs.bestnis.portal.members;

import java.time.OffsetDateTime;
import java.time.ZoneOffset;
import java.util.List;
import java.util.UUID;
import org.springframework.http.HttpStatus;
import org.springframework.jdbc.core.simple.JdbcClient;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.web.server.ResponseStatusException;
import rs.bestnis.portal.organization.OrganizationPolicy;

@Service
public class MemberService {
    private final JdbcClient jdbc;
    private final OrganizationPolicy organization;

    public MemberService(JdbcClient jdbc, OrganizationPolicy organization) {
        this.jdbc = jdbc;
        this.organization = organization;
    }

    public List<Summary> list(String search, Member.Category category, int page) {
        String pattern = "%" + search.strip().toLowerCase(java.util.Locale.ROOT)
                .replace("!", "!!").replace("%", "!%").replace("_", "!_") + "%";
        return jdbc.sql("""
                SELECT id, first_name AS firstName, last_name AS lastName, category,
                       registered_at AS registeredAt
                FROM portal_member
                WHERE search_name LIKE :search ESCAPE '!'
                  AND (:category IS NULL OR category = :category)
                ORDER BY last_name, first_name, id LIMIT 50 OFFSET :offset
                """).param("search", pattern)
                .param("category", category == null ? null : category.name(), java.sql.Types.VARCHAR)
                .param("offset", (long) page * 50).query(Summary.class).list();
    }

    public Member find(UUID id) {
        return jdbc.sql("""
                SELECT id, first_name AS firstName, last_name AS lastName, category, email, phone,
                       registered_at AS registeredAt, version
                FROM portal_member WHERE id = :id
                """).param("id", id).query(Member.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "Član nije pronađen."));
    }

    @Transactional
    public void register(UUID id, String firstName, String lastName, OffsetDateTime now,
                         String actor, String reference) {
        jdbc.sql("""
                INSERT INTO portal_member (id, first_name, last_name, category, registered_at, search_name)
                VALUES (:id, :firstName, :lastName, 'YOUNG', :now, :searchName)
                """).param("id", id).param("firstName", firstName).param("lastName", lastName)
                .param("now", now).param("searchName", searchName(firstName, lastName)).update();
        event(id, 0, "REGISTERED", Member.Category.YOUNG, actor, reference, now);
    }

    @Transactional
    public Member update(UUID id, long version, String firstName, String lastName, String email,
                         String phone, String reference, String actor) {
        var current = find(id);
        requireCurrentVersion(current, version);
        int count = jdbc.sql("""
                UPDATE portal_member SET first_name = :firstName, last_name = :lastName,
                       email = :email, phone = :phone, search_name = :searchName, version = version + 1
                WHERE id = :id AND version = :version
                """).param("id", id).param("version", version).param("firstName", firstName.strip())
                .param("lastName", lastName.strip()).param("email", email.strip())
                .param("phone", phone.strip()).param("searchName", searchName(firstName.strip(), lastName.strip())).update();
        requireUpdated(count);
        event(id, version + 1, "PROFILE_UPDATED", current.category(), actor, reference.strip(),
                OffsetDateTime.now(ZoneOffset.UTC));
        return find(id);
    }

    @Transactional
    public Member changeCategory(UUID id, long version, Member.Category category, String reference, String actor) {
        organization.lock();
        var current = find(id);
        requireCurrentVersion(current, version);
        boolean allowed = switch (current.category()) {
            case YOUNG -> category == Member.Category.REGULAR || category == Member.Category.ALUMNI;
            case REGULAR -> category == Member.Category.YOUNG || category == Member.Category.ALUMNI
                    || category == Member.Category.HONORARY;
            case ALUMNI, HONORARY -> false;
        };
        if (!allowed) {
            throw new ResponseStatusException(HttpStatus.CONFLICT, "Promena kategorije nije podržana u ovom postupku.");
        }
        organization.validateCategoryChange(id, category.name());
        int count = jdbc.sql("""
                UPDATE portal_member SET category = :category, version = version + 1
                WHERE id = :id AND version = :version
                """).param("id", id).param("version", version).param("category", category.name()).update();
        requireUpdated(count);
        event(id, version + 1, "CATEGORY_CHANGED", category, actor, reference.strip(),
                OffsetDateTime.now(ZoneOffset.UTC));
        return find(id);
    }

    public List<Event> history(UUID id) {
        find(id);
        return jdbc.sql("""
                SELECT version, action, category, actor, reference, created_at AS createdAt
                FROM member_event WHERE member_id = :id ORDER BY version
                """).param("id", id).query(Event.class).list();
    }

    private void requireUpdated(int count) {
        if (count != 1) {
            throw new ResponseStatusException(HttpStatus.CONFLICT, "Podaci su izmenjeni. Osvežite profil.");
        }
    }

    private void requireCurrentVersion(Member current, long version) {
        if (current.version() != version) {
            throw new ResponseStatusException(HttpStatus.CONFLICT, "Podaci su izmenjeni. Osvežite profil.");
        }
    }

    private String searchName(String firstName, String lastName) {
        return (firstName + " " + lastName).toLowerCase(java.util.Locale.ROOT);
    }

    private void event(UUID id, long version, String action, Member.Category category,
                       String actor, String reference, OffsetDateTime now) {
        jdbc.sql("""
                INSERT INTO member_event (member_id, version, action, category, actor, reference, created_at)
                VALUES (:id, :version, :action, :category, :actor, :reference, :now)
                """).param("id", id).param("version", version).param("action", action)
                .param("category", category.name()).param("actor", actor).param("reference", reference)
                .param("now", now).update();
    }

    public record Summary(UUID id, String firstName, String lastName, Member.Category category,
                          OffsetDateTime registeredAt) {}
    public record Event(long version, String action, Member.Category category, String actor,
                        String reference, OffsetDateTime createdAt) {}
}
