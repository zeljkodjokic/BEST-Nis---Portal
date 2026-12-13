package rs.bestnis.portal.polls;

import jakarta.validation.Valid;
import jakarta.validation.constraints.*;
import java.time.OffsetDateTime;
import java.util.List;
import java.util.UUID;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.security.core.Authentication;
import org.springframework.security.oauth2.core.oidc.user.OidcUser;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/v1/polls")
@PreAuthorize("hasAnyRole('MEMBER', 'HR', 'IO', 'NO', 'SECRETARY')")
public class PollController {
    private final PollService service;
    public PollController(PollService service) { this.service = service; }

    @GetMapping public List<PollService.Summary> list(Authentication actor) { return service.list(actorKey(actor)); }
    @GetMapping("/{id}") public PollService.Detail get(@PathVariable UUID id, Authentication actor) {
        return service.get(id, actorKey(actor));
    }
    @PostMapping @PreAuthorize("hasAnyRole('HR', 'IO', 'NO', 'SECRETARY')")
    public PollService.Detail create(@Valid @RequestBody CreateInput input, Authentication actor) {
        return service.create(input, actorKey(actor));
    }
    @PostMapping("/{id}/open") @PreAuthorize("hasAnyRole('HR', 'IO', 'NO', 'SECRETARY')")
    public PollService.Detail open(@PathVariable UUID id, Authentication actor) {
        return service.open(id, actorKey(actor));
    }
    @PostMapping("/{id}/vote") public PollService.Detail vote(@PathVariable UUID id, @Valid @RequestBody VoteInput input,
                                                                 Authentication actor) {
        return service.vote(id, input.answers(), actorKey(actor));
    }
    @PostMapping("/{id}/close") @PreAuthorize("hasAnyRole('HR', 'IO', 'NO', 'SECRETARY')")
    public PollService.Detail close(@PathVariable UUID id, Authentication actor) {
        return service.close(id, actorKey(actor));
    }
    @PostMapping("/{id}/cancel") @PreAuthorize("hasAnyRole('HR', 'IO', 'NO', 'SECRETARY')")
    public PollService.Detail cancel(@PathVariable UUID id, Authentication actor) {
        return service.cancel(id, actorKey(actor));
    }

    private String actorKey(Authentication actor) {
        if (actor.getPrincipal() instanceof OidcUser user) return "OIDC:" + user.getIssuer() + "#" + user.getSubject();
        return actor.getName();
    }

    public record CreateInput(@NotBlank @Size(max=160) String title, @Size(max=2000) String description,
        @NotNull @Future OffsetDateTime closesAt, @NotEmpty @Size(max=20) List<@Valid QuestionInput> questions,
        @NotEmpty @Size(max=30) List<@Valid AudienceInput> audience) {}
    public record QuestionInput(@NotBlank @Size(max=500) String prompt, @NotEmpty @Size(max=20) List<@NotBlank @Size(max=200) String> options,
        @Min(0) int minChoices, @Min(1) int maxChoices) {}
    public record AudienceInput(@NotNull AudienceType type, @NotBlank @Size(max=40) String value) {}
    public enum AudienceType { ALL_MEMBERS, CATEGORY, BOARD, DEPARTMENT, PERSON }
    public record VoteInput(@NotEmpty List<@Valid AnswerInput> answers) {}
    public record AnswerInput(@NotNull UUID questionId, @NotNull List<@NotNull UUID> optionIds) {}
}
