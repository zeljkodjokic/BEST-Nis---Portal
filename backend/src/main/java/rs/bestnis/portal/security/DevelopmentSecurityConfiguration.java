package rs.bestnis.portal.security;

import org.springframework.beans.factory.annotation.Value;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;
import org.springframework.context.annotation.Profile;
import org.springframework.http.HttpStatus;
import org.springframework.security.config.annotation.method.configuration.EnableMethodSecurity;
import org.springframework.security.config.annotation.web.builders.HttpSecurity;
import org.springframework.security.core.userdetails.User;
import org.springframework.security.core.userdetails.UserDetailsService;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.security.provisioning.InMemoryUserDetailsManager;
import org.springframework.security.web.SecurityFilterChain;
import org.springframework.security.web.authentication.HttpStatusEntryPoint;
import org.springframework.security.web.authentication.AnonymousAuthenticationFilter;
import rs.bestnis.portal.accounts.AccountLinkService;
import rs.bestnis.portal.accounts.LinkedAccountAuthorityFilter;

@Configuration
@Profile("dev")
@EnableMethodSecurity
public class DevelopmentSecurityConfiguration {
    @Bean
    UserDetailsService developmentUsers(@Value("${PORTAL_DEV_PASSWORD}") String password) {
        if (password.length() < 16 || password.getBytes(java.nio.charset.StandardCharsets.UTF_8).length > 72) {
            throw new IllegalArgumentException("PORTAL_DEV_PASSWORD must contain at least 16 characters and at most 72 UTF-8 bytes");
        }
        var encoded = "{bcrypt}" + new BCryptPasswordEncoder().encode(password);
        return new InMemoryUserDetailsManager(
                User.withUsername("hr").password(encoded).roles("HR").build(),
                User.withUsername("io").password(encoded).roles("IO").build(),
                User.withUsername("sekretar").password(encoded).roles("SECRETARY").build(),
                User.withUsername("no").password(encoded).roles("NO").build());
    }

    @Bean
    SecurityFilterChain developmentSecurity(HttpSecurity http, AccountLinkService accounts,
                                            @Value("${portal.identity.issuer:dev}") String issuer) throws Exception {
        http.authorizeHttpRequests(requests -> requests
                .requestMatchers("/api/v1/status", "/api/v1/session/csrf", "/api/v1/session/login-mode",
                        "/api/v1/session/login").permitAll()
                .requestMatchers("/api/v1/session", "/api/v1/admissions", "/api/v1/admissions/**",
                        "/api/v1/polls", "/api/v1/polls/**", "/api/v1/assembly/**",
                        "/api/v1/members", "/api/v1/members/**", "/api/v1/organization/**")
                .authenticated()
                .anyRequest().denyAll());
        http.requestCache(cache -> cache.disable());
        http.formLogin(form -> form
                .loginProcessingUrl("/api/v1/session/login")
                .successHandler((request, response, authentication) -> response.setStatus(204))
                .failureHandler((request, response, failure) -> response.setStatus(401))
                .permitAll());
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
