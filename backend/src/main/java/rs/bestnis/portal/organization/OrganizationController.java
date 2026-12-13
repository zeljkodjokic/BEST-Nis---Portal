package rs.bestnis.portal.organization;

import jakarta.validation.Valid;
import jakarta.validation.constraints.Min;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Size;
import java.time.LocalDate;
import java.util.List;
import java.util.UUID;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.security.core.Authentication;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/v1")
@PreAuthorize("hasAnyRole('HR', 'IO', 'NO', 'SECRETARY')")
public class OrganizationController {
    private final OrganizationService service;
    public OrganizationController(OrganizationService service) { this.service = service; }

    @GetMapping("/organization/positions")
    public List<OrganizationService.Position> positions() { return service.positions(); }

    @GetMapping("/organization/heads")
    public List<OrganizationService.Head> heads(@RequestParam Department department, @RequestParam LocalDate on) {
        return service.heads(department.name(), on);
    }

    @GetMapping("/members/{id}/organization")
    public OrganizationService.Profile profile(@PathVariable UUID id) { return service.profile(id); }

    @PostMapping("/members/{id}/mandates")
    @PreAuthorize("hasRole('SECRETARY')")
    public OrganizationService.Profile assignMandate(@PathVariable UUID id, @Valid @RequestBody MandateInput input,
                                                     Authentication actor) {
        return service.assignMandate(id, input.positionCode(), input.startsOn(), input.endsOn(),
                input.reference(), actor.getName());
    }

    @PostMapping("/members/{id}/departments")
    @PreAuthorize("hasRole('SECRETARY')")
    public OrganizationService.Profile assignDepartment(@PathVariable UUID id, @Valid @RequestBody DepartmentInput input,
                                                        Authentication actor) {
        return service.assignDepartment(id, input.department().name(), input.startsOn(), input.endsOn(),
                input.approvingMandateId(), input.reference(), actor.getName());
    }

    @PostMapping("/organization/mandates/{id}/end")
    @PreAuthorize("hasRole('SECRETARY')")
    public OrganizationService.Profile endMandate(@PathVariable UUID id, @Valid @RequestBody EndInput input,
                                                  Authentication actor) {
        return service.endMandate(id, input.version(), input.endsOn(), input.reference(), actor.getName());
    }

    @PostMapping("/organization/departments/{id}/end")
    @PreAuthorize("hasRole('SECRETARY')")
    public OrganizationService.Profile endDepartment(@PathVariable UUID id, @Valid @RequestBody EndInput input,
                                                     Authentication actor) {
        return service.endDepartment(id, input.version(), input.endsOn(), input.reference(), actor.getName());
    }

    @PostMapping("/organization/mandates/{id}/void")
    @PreAuthorize("hasRole('SECRETARY')")
    public OrganizationService.Profile voidMandate(@PathVariable UUID id, @Valid @RequestBody VoidInput input,
                                                   Authentication actor) {
        return service.voidAssignment(id, true, input.version(), input.reference(), actor.getName());
    }

    @PostMapping("/organization/departments/{id}/void")
    @PreAuthorize("hasRole('SECRETARY')")
    public OrganizationService.Profile voidDepartment(@PathVariable UUID id, @Valid @RequestBody VoidInput input,
                                                      Authentication actor) {
        return service.voidAssignment(id, false, input.version(), input.reference(), actor.getName());
    }

    public enum Department { CR, PR, HR, IT }
    public record MandateInput(@NotBlank @Size(max = 30) String positionCode,
                               @NotNull LocalDate startsOn, @NotNull LocalDate endsOn,
                               @NotBlank @Size(max = 300) String reference) {}
    public record DepartmentInput(@NotNull Department department, @NotNull LocalDate startsOn, LocalDate endsOn,
                                  @NotNull UUID approvingMandateId, @NotBlank @Size(max = 300) String reference) {}
    public record EndInput(@NotNull @Min(0) Long version, @NotNull LocalDate endsOn,
                           @NotBlank @Size(max = 300) String reference) {}
    public record VoidInput(@NotNull @Min(0) Long version, @NotBlank @Size(max = 300) String reference) {}
}
