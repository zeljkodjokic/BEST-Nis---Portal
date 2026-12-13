package rs.bestnis.portal.admissions;

import java.time.OffsetDateTime;
import java.util.UUID;

public record Admission(UUID id, String firstName, String lastName, String description,
                        Stage stage, long version, OffsetDateTime createdAt) {
    public enum Stage { APPLICANT, OBSERVER, IO_PENDING, READY_FOR_REGISTER, MEMBER, REJECTED }

    public enum Action {
        HR_ACCEPT_OBSERVER, HR_REJECT_OBSERVER, HR_PROPOSE_MEMBER, HR_DECLINE_MEMBER,
        IO_CONFIRM_MEMBER, IO_DECLINE_MEMBER, REGISTER
    }
}
