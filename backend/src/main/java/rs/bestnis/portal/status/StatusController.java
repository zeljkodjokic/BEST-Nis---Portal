package rs.bestnis.portal.status;

import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RestController;

@RestController
public class StatusController {
    @GetMapping("/api/v1/status")
    public Status status() {
        return new Status("BEST Niš", "UP");
    }

    public record Status(String application, String status) {}
}
