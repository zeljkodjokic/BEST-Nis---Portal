package rs.bestnis.portal.members;

import jakarta.validation.Valid;
import jakarta.validation.constraints.Email;
import jakarta.validation.constraints.Max;
import jakarta.validation.constraints.Min;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Size;
import java.util.List;
import java.util.UUID;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.security.core.Authentication;
import org.springframework.validation.annotation.Validated;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/v1/members")
@Validated
public class MemberController {
    private final MemberService service;

    public MemberController(MemberService service) { this.service = service; }

    @GetMapping
    @PreAuthorize("hasAnyRole('HR', 'IO', 'NO', 'SECRETARY')")
    public List<MemberService.Summary> list(@RequestParam(defaultValue = "") @Size(max = 100) String search,
                                            @RequestParam(required = false) Member.Category category,
                                            @RequestParam(defaultValue = "0") @Min(0) @Max(100000) int page) {
        return service.list(search, category, page);
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAnyRole('HR', 'IO', 'NO', 'SECRETARY')")
    public Member find(@PathVariable UUID id) { return service.find(id); }

    @GetMapping("/{id}/history")
    @PreAuthorize("hasAnyRole('HR', 'IO', 'NO', 'SECRETARY')")
    public List<MemberService.Event> history(@PathVariable UUID id) { return service.history(id); }

    @PutMapping("/{id}")
    @PreAuthorize("hasRole('SECRETARY')")
    public Member update(@PathVariable UUID id, @Valid @RequestBody ProfileUpdate update, Authentication actor) {
        return service.update(id, update.version(), update.firstName(), update.lastName(),
                update.email(), update.phone(), update.reference(), actor.getName());
    }

    @PostMapping("/{id}/category")
    @PreAuthorize("hasRole('SECRETARY')")
    public Member changeCategory(@PathVariable UUID id, @Valid @RequestBody CategoryUpdate update,
                                 Authentication actor) {
        return service.changeCategory(id, update.version(), update.category(), update.reference(), actor.getName());
    }

    public record ProfileUpdate(@NotNull @Min(0) Long version,
                                @NotBlank @Size(max = 100) String firstName,
                                @NotBlank @Size(max = 100) String lastName,
                                @NotNull @Email @Size(max = 254) String email,
                                @NotNull @Size(max = 40) String phone,
                                @NotBlank @Size(max = 300) String reference) {}
    public record CategoryUpdate(@NotNull @Min(0) Long version, @NotNull Member.Category category,
                                 @NotBlank @Size(max = 300) String reference) {}
}
