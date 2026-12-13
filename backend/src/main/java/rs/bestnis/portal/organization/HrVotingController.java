package rs.bestnis.portal.organization;

import jakarta.validation.Valid;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Size;
import java.time.LocalDate;
import java.util.UUID;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.security.core.Authentication;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/v1")
@PreAuthorize("hasAnyRole('HR', 'IO', 'NO', 'SECRETARY')")
public class HrVotingController {
    private final HrVotingService service;
    public HrVotingController(HrVotingService service) { this.service = service; }

    @GetMapping("/members/{id}/hr-voting")
    public HrVotingService.Profile profile(@PathVariable UUID id) { return service.profile(id); }

    @PostMapping("/members/{id}/hr-voting")
    @PreAuthorize("hasRole('SECRETARY')")
    public HrVotingService.Profile grant(@PathVariable UUID id, @Valid @RequestBody GrantInput input,
                                         Authentication actor) {
        return service.grant(id, input.departmentMembershipId(), input.startsOn(), input.endsOn(),
                input.reference(), actor.getName());
    }

    @PostMapping("/organization/hr-voting/{id}/end")
    @PreAuthorize("hasRole('SECRETARY')")
    public HrVotingService.Profile end(@PathVariable UUID id, @Valid @RequestBody OrganizationController.EndInput input,
                                       Authentication actor) {
        return service.end(id, input.version(), input.endsOn(), input.reference(), actor.getName());
    }

    @PostMapping("/organization/hr-voting/{id}/void")
    @PreAuthorize("hasRole('SECRETARY')")
    public HrVotingService.Profile voidGrant(@PathVariable UUID id, @Valid @RequestBody OrganizationController.VoidInput input,
                                             Authentication actor) {
        return service.voidGrant(id, input.version(), input.reference(), actor.getName());
    }

    public record GrantInput(@NotNull UUID departmentMembershipId, @NotNull LocalDate startsOn, LocalDate endsOn,
                              @NotBlank @Size(max = 300) String reference) {}
}
