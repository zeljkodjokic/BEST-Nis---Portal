package rs.bestnis.portal.assembly;

import jakarta.validation.Valid;
import jakarta.validation.constraints.Future;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Size;
import jakarta.validation.constraints.Min;
import java.time.OffsetDateTime;
import java.util.List;
import java.util.UUID;
import org.springframework.http.HttpStatus;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.security.core.Authentication;
import org.springframework.security.oauth2.core.oidc.user.OidcUser;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/v1/assembly/meetings")
@PreAuthorize("hasAnyRole('MEMBER', 'IO', 'SECRETARY', 'HR', 'NO')")
public class AssemblyController {
    private final AssemblyService service;

    public AssemblyController(AssemblyService service) { this.service = service; }

    @GetMapping public List<AssemblyService.MeetingSummary> list(Authentication actor) {
        return service.list(actorKey(actor));
    }

    @GetMapping("/{id}") public AssemblyService.Meeting get(@PathVariable UUID id, Authentication actor) {
        return service.get(id, actorKey(actor));
    }

    @PutMapping("/{id}") @PreAuthorize("hasAnyRole('IO', 'SECRETARY')")
    public AssemblyService.Meeting update(@PathVariable UUID id, @Valid @RequestBody UpdateInput input, Authentication actor) {
        return service.update(id, input, actorKey(actor));
    }

    @PostMapping @ResponseStatus(HttpStatus.CREATED)
    @PreAuthorize("hasAnyRole('IO', 'SECRETARY')")
    public AssemblyService.Meeting create(@Valid @RequestBody CreateInput input, Authentication actor) {
        return service.create(input, actorKey(actor));
    }

    @PostMapping("/{id}/agenda") @PreAuthorize("hasAnyRole('IO', 'SECRETARY')")
    public AssemblyService.Meeting addAgenda(@PathVariable UUID id, @Valid @RequestBody AgendaInput input, Authentication actor) {
        return service.addAgendaItem(id, input, actorKey(actor));
    }

    @PutMapping("/{id}/agenda/{itemId}") @PreAuthorize("hasAnyRole('IO', 'SECRETARY')")
    public AssemblyService.Meeting updateAgenda(@PathVariable UUID id, @PathVariable UUID itemId,
            @Valid @RequestBody AgendaInput input, Authentication actor) {
        return service.updateAgendaItem(id, itemId, input, actorKey(actor));
    }

    @DeleteMapping("/{id}/agenda/{itemId}") @PreAuthorize("hasAnyRole('IO', 'SECRETARY')")
    public AssemblyService.Meeting deleteAgenda(@PathVariable UUID id, @PathVariable UUID itemId, Authentication actor) {
        return service.deleteAgendaItem(id, itemId, actorKey(actor));
    }

    @PostMapping("/{id}/announce") @PreAuthorize("hasAnyRole('IO', 'SECRETARY')")
    public AssemblyService.Meeting announce(@PathVariable UUID id, @Valid @RequestBody AnnounceInput input, Authentication actor) {
        return service.announce(id, input, actorKey(actor));
    }

    @PostMapping("/{id}/cancel") @PreAuthorize("hasAnyRole('IO', 'SECRETARY')")
    public AssemblyService.Meeting cancel(@PathVariable UUID id, @Valid @RequestBody CancelInput input, Authentication actor) {
        return service.cancel(id, input, actorKey(actor));
    }

    private String actorKey(Authentication actor) {
        if (actor.getPrincipal() instanceof OidcUser user) return "OIDC:" + user.getIssuer() + "#" + user.getSubject();
        return actor.getName();
    }

    public enum MeetingType { ORDINARY, EXTRAORDINARY, VIRTUAL }
    public record CreateInput(@NotBlank @Size(max=200) String title, @NotNull MeetingType type,
                              @NotNull @Future OffsetDateTime scheduledAt, @NotNull @Size(max=250) String location) {}
    public record UpdateInput(@NotNull @Min(0) Long version, @NotBlank @Size(max=200) String title,
                              @NotNull MeetingType type, @NotNull @Future OffsetDateTime scheduledAt,
                              @NotNull @Size(max=250) String location) {}
    public record AgendaInput(@NotBlank @Size(max=200) String title, @NotNull @Size(max=2000) String description) {}
    public record AnnounceInput(@NotBlank @Size(max=300) String noticeReference) {}
    public record CancelInput(@NotBlank @Size(max=300) String reference) {}
}
