package rs.bestnis.portal.security;

import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;
import org.springframework.context.annotation.Profile;
import org.springframework.http.HttpStatus;
import org.springframework.security.config.annotation.method.configuration.EnableMethodSecurity;
import org.springframework.security.config.annotation.web.builders.HttpSecurity;
import org.springframework.security.web.SecurityFilterChain;
import org.springframework.security.web.authentication.HttpStatusEntryPoint;
import org.springframework.security.web.authentication.AnonymousAuthenticationFilter;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.security.oauth2.client.registration.ClientRegistrationRepository;
import org.springframework.security.oauth2.client.web.DefaultOAuth2AuthorizationRequestResolver;
import org.springframework.security.oauth2.client.web.OAuth2AuthorizationRequestCustomizers;
import org.springframework.security.oauth2.client.web.OAuth2AuthorizationRequestRedirectFilter;
import rs.bestnis.portal.accounts.AccountLinkService;
import rs.bestnis.portal.accounts.LinkedAccountAuthorityFilter;

@Configuration
@Profile("oidc")
@EnableMethodSecurity
public class OidcSecurityConfiguration {
    @Bean
    SecurityFilterChain oidcSecurity(HttpSecurity http, AccountLinkService accounts,
                                     ClientRegistrationRepository registrations,
                                     @Value("${portal.identity.issuer}") String issuer) throws Exception {
        http.authorizeHttpRequests(requests -> requests
                .requestMatchers("/api/v1/status", "/api/v1/session/login-mode", "/api/v1/session/csrf",
                        "/oauth2/**", "/login/oauth2/**").permitAll()
                .requestMatchers("/api/v1/**").authenticated()
                .anyRequest().denyAll());
        var authorizationRequests = new DefaultOAuth2AuthorizationRequestResolver(registrations,
                OAuth2AuthorizationRequestRedirectFilter.DEFAULT_AUTHORIZATION_REQUEST_BASE_URI);
        authorizationRequests.setAuthorizationRequestCustomizer(OAuth2AuthorizationRequestCustomizers.withPkce());
        http.oauth2Login(login -> login
                .authorizationEndpoint(endpoint -> endpoint.authorizationRequestResolver(authorizationRequests))
                .defaultSuccessUrl("/", true));
        http.logout(logout -> logout.logoutUrl("/api/v1/session/logout")
                .logoutSuccessHandler((request, response, authentication) -> response.setStatus(204)));
        http.exceptionHandling(errors -> errors
                .authenticationEntryPoint(new HttpStatusEntryPoint(HttpStatus.UNAUTHORIZED)));
        http.headers(headers -> headers.contentSecurityPolicy(csp -> csp
                .policyDirectives("default-src 'none'; frame-ancestors 'none'")));
        http.addFilterAfter(new LinkedAccountAuthorityFilter(accounts, issuer), AnonymousAuthenticationFilter.class);
        return http.build();
    }
}
