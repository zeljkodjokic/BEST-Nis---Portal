package rs.bestnis.portal.accounts;

import jakarta.servlet.FilterChain;
import jakarta.servlet.ServletException;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import java.io.IOException;
import org.springframework.security.authentication.UsernamePasswordAuthenticationToken;
import org.springframework.security.oauth2.core.oidc.user.OidcUser;
import org.springframework.security.core.context.SecurityContextHolder;
import org.springframework.web.filter.OncePerRequestFilter;

/** Replaces bootstrap/dev grants with rights derived from the linked member record. */
public class LinkedAccountAuthorityFilter extends OncePerRequestFilter {
    private final AccountLinkService accounts;
    private final String issuer;

    public LinkedAccountAuthorityFilter(AccountLinkService accounts, String issuer) {
        this.accounts = accounts;
        this.issuer = issuer;
    }

    @Override
    protected void doFilterInternal(HttpServletRequest request, HttpServletResponse response, FilterChain chain)
            throws ServletException, IOException {
        var context = SecurityContextHolder.getContext();
        var current = context.getAuthentication();
        if (current != null && current.isAuthenticated()
                && !(current instanceof org.springframework.security.authentication.AnonymousAuthenticationToken)) {
            String resolvedIssuer = issuer;
            String subject = current.getName();
            if (current.getPrincipal() instanceof OidcUser oidcUser) {
                resolvedIssuer = oidcUser.getIssuer().toString();
                subject = oidcUser.getSubject();
            }
            var derived = accounts.authorities(resolvedIssuer, subject);
            if (!derived.isEmpty()) {
                var replacement = new UsernamePasswordAuthenticationToken(current.getPrincipal(), current.getCredentials(),
                        derived.stream().map(org.springframework.security.core.authority.SimpleGrantedAuthority::new).toList());
                replacement.setDetails(current.getDetails());
                context.setAuthentication(replacement);
            }
        }
        chain.doFilter(request, response);
    }
}
