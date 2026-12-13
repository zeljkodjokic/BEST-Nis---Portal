package rs.bestnis.portal.accounts;

import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.time.ZoneId;
import java.time.ZoneOffset;
import java.util.ArrayList;
import java.util.List;
import java.util.UUID;
import java.security.MessageDigest;
import java.security.SecureRandom;
import java.util.Base64;
import org.springframework.http.HttpStatus;
import org.springframework.jdbc.core.simple.JdbcClient;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.web.server.ResponseStatusException;

@Service
public class AccountLinkService {
    private static final SecureRandom RANDOM = new SecureRandom();
    private final JdbcClient jdbc;

    public AccountLinkService(JdbcClient jdbc) { this.jdbc = jdbc; }

    @Transactional
    public Link link(UUID memberId, String issuer, String subject, String reference, String actor) {
        requireMember(memberId);
        if (jdbc.sql("SELECT COUNT(*) FROM member_account_link WHERE member_id = :id")
                .param("id", memberId).query(Long.class).single() > 0) {
            throw new ResponseStatusException(HttpStatus.CONFLICT, "Član već ima povezani nalog.");
        }
        UUID id = UUID.randomUUID();
        var now = OffsetDateTime.now(ZoneOffset.UTC);
        try {
            jdbc.sql("""
                    INSERT INTO member_account_link (id, member_id, issuer, subject, linked_at, linked_by, reference)
                    VALUES (:id, :member, :issuer, :subject, :now, :actor, :reference)
                    """).param("id", id).param("member", memberId).param("issuer", issuer.strip())
                    .param("subject", subject.strip()).param("now", now).param("actor", actor)
                    .param("reference", reference.strip()).update();
        } catch (org.springframework.dao.DuplicateKeyException ex) {
            throw new ResponseStatusException(HttpStatus.CONFLICT, "Nalog je već povezan sa drugim članom.");
        }
        event(memberId, "LINKED", issuer, subject, actor, reference, now);
        jdbc.sql("DELETE FROM member_account_invitation WHERE member_id = :member").param("member", memberId).update();
        return get(memberId);
    }

    @Transactional
    public Invitation invite(UUID memberId, String reference, String actor) {
        requireMember(memberId);
        if (jdbc.sql("SELECT COUNT(*) FROM member_account_link WHERE member_id = :member")
                .param("member", memberId).query(Long.class).single() > 0) {
            throw new ResponseStatusException(HttpStatus.CONFLICT, "Član već ima povezani nalog.");
        }
        byte[] bytes = new byte[32];
        RANDOM.nextBytes(bytes);
        String token = Base64.getUrlEncoder().withoutPadding().encodeToString(bytes);
        OffsetDateTime now = OffsetDateTime.now(ZoneOffset.UTC);
        jdbc.sql("DELETE FROM member_account_invitation WHERE member_id = :member").param("member", memberId).update();
        jdbc.sql("""
                INSERT INTO member_account_invitation (member_id, token_hash, expires_at, issued_at, issued_by, reference)
                VALUES (:member, :hash, :expires, :now, :actor, :reference)
                """).param("member", memberId).param("hash", hash(token)).param("expires", now.plusHours(72))
                .param("now", now).param("actor", actor).param("reference", reference.strip()).update();
        return new Invitation(token, now.plusHours(72));
    }

    @Transactional
    public UUID claim(String token, String issuer, String subject) {
        String tokenHash = hash(token);
        var invitation = jdbc.sql("""
                SELECT member_id AS memberId, expires_at AS expiresAt
                FROM member_account_invitation WHERE token_hash = :hash FOR UPDATE
                """).param("hash", tokenHash).query(InvitationRow.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.BAD_REQUEST, "Pozivnica nije važeća."));
        OffsetDateTime now = OffsetDateTime.now(ZoneOffset.UTC);
        if (!now.isBefore(invitation.expiresAt())) {
            jdbc.sql("DELETE FROM member_account_invitation WHERE token_hash = :hash").param("hash", tokenHash).update();
            throw new ResponseStatusException(HttpStatus.BAD_REQUEST, "Pozivnica je istekla.");
        }
        link(invitation.memberId(), issuer, subject, "Pozivnica za aktivaciju", "OIDC:" + issuer + "#" + subject);
        return invitation.memberId();
    }

    @Transactional
    public Link unlink(UUID memberId, String reference, String actor) {
        var current = jdbc.sql("SELECT issuer, subject FROM member_account_link WHERE member_id = :member")
                .param("member", memberId).query(AccountIdentity.class).optional()
                .orElseThrow(() -> new ResponseStatusException(HttpStatus.NOT_FOUND, "Član nema povezani nalog."));
        jdbc.sql("DELETE FROM member_account_link WHERE member_id = :member").param("member", memberId).update();
        event(memberId, "UNLINKED", current.issuer(), current.subject(), actor, reference,
                OffsetDateTime.now(ZoneOffset.UTC));
        return get(memberId);
    }

    public Link get(UUID memberId) {
        requireMember(memberId);
        var identity = jdbc.sql("SELECT issuer, subject, linked_at AS linkedAt, linked_by AS linkedBy, reference "
                        + "FROM member_account_link WHERE member_id = :member")
                .param("member", memberId).query(Identity.class).optional().orElse(null);
        var history = jdbc.sql("""
                SELECT action, issuer, subject, actor, reference, created_at AS createdAt
                FROM member_account_event WHERE member_id = :member ORDER BY created_at, id
                """).param("member", memberId).query(Event.class).list();
        return new Link(memberId, identity, history);
    }

    public List<String> authorities(String issuer, String subject) {
        UUID memberId = jdbc.sql("SELECT member_id FROM member_account_link WHERE issuer = :issuer AND subject = :subject")
                .param("issuer", issuer).param("subject", subject).query(UUID.class).optional().orElse(null);
        if (memberId == null) return List.of();
        var roles = new ArrayList<String>();
        roles.add("ROLE_MEMBER");
        LocalDate today = LocalDate.now(ZoneId.of("Europe/Belgrade"));
        var category = jdbc.sql("SELECT category FROM portal_member WHERE id = :member")
                .param("member", memberId).query(String.class).optional().orElse(null);
        if (category == null) return List.of();
        jdbc.sql("""
                SELECT DISTINCT p.board, p.code AS positionCode, p.department
                FROM organization_mandate m JOIN organization_position p ON p.code = m.position_code
                WHERE m.member_id = :member AND m.starts_on <= :today AND m.ends_on > :today AND NOT m.voided
                """).param("member", memberId).param("today", today).query(Mandate.class).list().forEach(m -> {
                    if (m.board().equals("IO")) roles.add("ROLE_IO");
                    if (m.board().equals("NO")) roles.add("ROLE_NO");
                    if (m.positionCode().equals("SECRETARY")) roles.add("ROLE_SECRETARY");
                    if (m.positionCode().equals("VP_IT")) roles.add("ROLE_IT");
                });
        boolean inHr = jdbc.sql("""
                SELECT COUNT(*) FROM department_membership
                WHERE member_id = :member AND department = 'HR' AND starts_on <= :today
                  AND (ends_on IS NULL OR ends_on > :today) AND NOT voided
                """).param("member", memberId).param("today", today).query(Long.class).single() > 0;
        if (inHr) roles.add("ROLE_HR");
        if (inHr && (category.equals("YOUNG") || category.equals("REGULAR"))) {
            long vote = jdbc.sql("""
                    SELECT COUNT(*) FROM hr_voting_entitlement e JOIN department_membership d
                      ON d.id = e.department_membership_id
                    WHERE d.member_id = :member AND d.department = 'HR' AND NOT d.voided
                      AND e.starts_on <= :today AND (e.ends_on IS NULL OR e.ends_on > :today)
                      AND NOT e.voided AND d.starts_on <= :today AND (d.ends_on IS NULL OR d.ends_on > :today)
                    """).param("member", memberId).param("today", today).query(Long.class).single();
            if (vote > 0) roles.add("ROLE_HR_VOTER");
        }
        roles.add("ROLE_" + category);
        return List.copyOf(roles);
    }

    private void requireMember(UUID id) {
        if (jdbc.sql("SELECT COUNT(*) FROM portal_member WHERE id = :id").param("id", id)
                .query(Long.class).single() == 0) {
            throw new ResponseStatusException(HttpStatus.NOT_FOUND, "Član nije pronađen.");
        }
    }

    private String hash(String token) {
        if (token == null || token.length() < 40 || token.length() > 100) {
            throw new ResponseStatusException(HttpStatus.BAD_REQUEST, "Pozivnica nije važeća.");
        }
        try {
            return java.util.HexFormat.of().formatHex(MessageDigest.getInstance("SHA-256")
                    .digest(token.getBytes(java.nio.charset.StandardCharsets.UTF_8)));
        } catch (java.security.NoSuchAlgorithmException ex) {
            throw new IllegalStateException("SHA-256 is required by the Java runtime", ex);
        }
    }

    private void event(UUID member, String action, String issuer, String subject, String actor, String reference,
                       OffsetDateTime now) {
        jdbc.sql("""
                INSERT INTO member_account_event (id, member_id, action, issuer, subject, actor, reference, created_at)
                VALUES (:id, :member, :action, :issuer, :subject, :actor, :reference, :now)
                """).param("id", UUID.randomUUID()).param("member", member).param("action", action)
                .param("issuer", issuer).param("subject", subject).param("actor", actor)
                .param("reference", reference.strip()).param("now", now).update();
    }

    public record Link(UUID memberId, Identity identity, List<Event> history) {}
    public record Invitation(String token, OffsetDateTime expiresAt) {}
    public record Identity(String issuer, String subject, OffsetDateTime linkedAt, String linkedBy, String reference) {}
    public record Event(String action, String issuer, String subject, String actor, String reference,
                        OffsetDateTime createdAt) {}
    private record Mandate(String board, String positionCode, String department) {}
    private record InvitationRow(UUID memberId, OffsetDateTime expiresAt) {}
    private record AccountIdentity(String issuer, String subject) {}
}
