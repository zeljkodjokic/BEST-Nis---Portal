package rs.bestnis.portal.accounts;

import jakarta.validation.Valid;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.Size;
import java.util.UUID;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.security.core.Authentication;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/v1/members/{memberId}/account-link")
@PreAuthorize("hasRole('SECRETARY')")
public class AccountLinkController {
    private final AccountLinkService service;
    public AccountLinkController(AccountLinkService service) { this.service = service; }

    @GetMapping
    public AccountLinkService.Link get(@PathVariable UUID memberId) { return service.get(memberId); }

    @PostMapping("/invitation")
    public AccountLinkService.Invitation invite(@PathVariable UUID memberId, @Valid @RequestBody InviteInput input,
                                                Authentication actor) {
        return service.invite(memberId, input.reference(), actor.getName());
    }

    @DeleteMapping
    public AccountLinkService.Link unlink(@PathVariable UUID memberId, @Valid @RequestBody UnlinkInput input,
                                          Authentication actor) {
        return service.unlink(memberId, input.reference(), actor.getName());
    }

    public record InviteInput(@NotBlank @Size(max = 300) String reference) {}
    public record UnlinkInput(@NotBlank @Size(max = 300) String reference) {}
}
