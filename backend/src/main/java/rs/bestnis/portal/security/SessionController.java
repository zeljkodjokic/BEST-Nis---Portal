package rs.bestnis.portal.security;

import java.util.List;
import org.springframework.security.core.Authentication;
import org.springframework.security.web.csrf.CsrfToken;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RestController;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.security.oauth2.core.oidc.user.OidcUser;

@RestController
public class SessionController {
    @Value("${portal.login.mode:development}") private String loginMode;

    @GetMapping("/api/v1/session/login-mode")
    public LoginMode loginMode() { return new LoginMode(loginMode); }

    @GetMapping("/api/v1/session/csrf")
    public Token csrf(CsrfToken token) {
        return new Token(token.getHeaderName(), token.getToken());
    }

    @GetMapping("/api/v1/session")
    public Session session(Authentication authentication) {
        String username = authentication.getName();
        if (authentication.getPrincipal() instanceof OidcUser oidcUser) {
            Object preferredUsername = oidcUser.getAttribute("preferred_username");
            if (preferredUsername instanceof String value && !value.isBlank()) username = value;
        }
        return new Session(username,
                authentication.getAuthorities().stream().map(authority -> authority.getAuthority()).toList());
    }

    public record Token(String headerName, String token) {}
    public record Session(String username, List<String> authorities) {}
    public record LoginMode(String mode) {}
}
