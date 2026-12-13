package rs.bestnis.portal.members;

import java.time.OffsetDateTime;
import java.util.UUID;

public record Member(UUID id, String firstName, String lastName, Category category,
                     String email, String phone, OffsetDateTime registeredAt, long version) {
    public enum Category { YOUNG, REGULAR, ALUMNI, HONORARY }
}
