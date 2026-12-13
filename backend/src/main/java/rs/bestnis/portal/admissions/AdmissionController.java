package rs.bestnis.portal.admissions;

import jakarta.validation.Valid;
import jakarta.validation.constraints.Max;
import jakarta.validation.constraints.Min;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Size;
import java.util.List;
import java.util.UUID;
import org.springframework.http.HttpStatus;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.security.core.Authentication;
import org.springframework.validation.annotation.Validated;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/v1/admissions")
@Validated
public class AdmissionController {
    private final AdmissionService service;

    public AdmissionController(AdmissionService service) {
        this.service = service;
    }

    @GetMapping
    @PreAuthorize("hasAnyRole('HR', 'IO', 'SECRETARY')")
    public List<Admission> list(@RequestParam(defaultValue = "0") @Min(0) @Max(100000) int page) {
        return service.list(page);
    }

    @PostMapping
    @ResponseStatus(HttpStatus.CREATED)
    @PreAuthorize("hasRole('HR')")
    public Admission create(@Valid @RequestBody Candidate candidate, Authentication actor) {
        return service.create(candidate.firstName(), candidate.lastName(), candidate.description(), actor.getName());
    }

    @GetMapping("/{id}/history")
    @PreAuthorize("hasAnyRole('HR', 'IO', 'SECRETARY')")
    public List<AdmissionService.Event> history(@PathVariable UUID id) {
        return service.history(id);
    }

    @PostMapping("/{id}/hr-decision")
    @PreAuthorize("hasRole('HR')")
    public Admission hr(@PathVariable UUID id, @Valid @RequestBody HrDecision decision, Authentication actor) {
        return service.decide(id, decision.version(), decision.action().action,
                decision.reference(), actor.getName());
    }

    @PostMapping("/{id}/io-decision")
    @PreAuthorize("hasRole('IO')")
    public Admission io(@PathVariable UUID id, @Valid @RequestBody BoardDecision decision, Authentication actor) {
        var action = decision.approved() ? Admission.Action.IO_CONFIRM_MEMBER : Admission.Action.IO_DECLINE_MEMBER;
        return service.decide(id, decision.version(), action, decision.reference(), actor.getName());
    }

    @PostMapping("/{id}/registration")
    @PreAuthorize("hasRole('SECRETARY')")
    public Admission register(@PathVariable UUID id, @Valid @RequestBody Registration registration,
                              Authentication actor) {
        return service.decide(id, registration.version(), Admission.Action.REGISTER,
                registration.reference(), actor.getName());
    }

    public record Candidate(@NotBlank @Size(max = 100) String firstName,
                            @NotBlank @Size(max = 100) String lastName,
                            @NotBlank @Size(max = 2000) String description) {}
    public record HrDecision(@NotNull @Min(0) Long version, @NotNull HrAction action,
                             @NotBlank @Size(max = 300) String reference) {}
    public record BoardDecision(@NotNull @Min(0) Long version, @NotNull Boolean approved,
                                @NotBlank @Size(max = 300) String reference) {}
    public record Registration(@NotNull @Min(0) Long version,
                               @NotBlank @Size(max = 300) String reference) {}
    public enum HrAction {
        ACCEPT_OBSERVER(Admission.Action.HR_ACCEPT_OBSERVER),
        REJECT_OBSERVER(Admission.Action.HR_REJECT_OBSERVER),
        PROPOSE_MEMBER(Admission.Action.HR_PROPOSE_MEMBER),
        DECLINE_MEMBER(Admission.Action.HR_DECLINE_MEMBER);
        final Admission.Action action;
        HrAction(Admission.Action action) { this.action = action; }
    }
}
