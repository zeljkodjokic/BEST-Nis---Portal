package rs.bestnis.portal.accounts;

import jakarta.validation.Valid;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.Size;
import java.util.UUID;
import org.springframework.http.HttpStatus;
import org.springframework.security.core.Authentication;
import org.springframework.security.oauth2.core.oidc.user.OidcUser;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RestController;
import org.springframework.web.server.ResponseStatusException;

@RestController
public class MemberAccountClaimController {
    private final AccountLinkService service;
    public MemberAccountClaimController(AccountLinkService service) { this.service = service; }

    @PostMapping("/api/v1/session/member-link/claim")
    public Claimed claim(@Valid @RequestBody ClaimInput input, Authentication authentication) {
        if (!(authentication.getPrincipal() instanceof OidcUser oidcUser)) {
            throw new ResponseStatusException(HttpStatus.FORBIDDEN, "Aktivacija zahteva prijavu preko BEST naloga.");
        }
        UUID memberId = service.claim(input.invitation(), oidcUser.getIssuer().toString(), oidcUser.getSubject());
        return new Claimed(memberId);
    }

    public record ClaimInput(@NotBlank @Size(min = 40, max = 100) String invitation) {}
    public record Claimed(UUID memberId) {}
}
