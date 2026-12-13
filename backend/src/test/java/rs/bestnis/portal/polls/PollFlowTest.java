package rs.bestnis.portal.polls;

import java.time.OffsetDateTime;
import java.util.List;
import java.util.UUID;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import rs.bestnis.portal.DatabaseIntegrationTest;
import static org.assertj.core.api.Assertions.*;

class PollFlowTest extends DatabaseIntegrationTest {
    @Autowired PollService polls;
    UUID member;

    @BeforeEach void setup() {
        jdbc.sql("DELETE FROM poll_vote").update(); jdbc.sql("DELETE FROM poll_ballot").update();
        jdbc.sql("DELETE FROM poll_voter").update(); jdbc.sql("DELETE FROM poll_option").update();
        jdbc.sql("DELETE FROM poll_question").update(); jdbc.sql("DELETE FROM poll_audience_rule").update();
        jdbc.sql("DELETE FROM poll").update(); clearRecords();
        member=UUID.randomUUID();
        jdbc.sql("INSERT INTO admission(id,first_name,last_name,description,stage,version,created_at) VALUES (:id,'Test','Član','','MEMBER',0,CURRENT_TIMESTAMP)").param("id",member).update();
        jdbc.sql("INSERT INTO member_registration(admission_id,registered_by,decision_reference,registered_at) VALUES (:id,'test','test',CURRENT_TIMESTAMP)").param("id",member).update();
        jdbc.sql("INSERT INTO portal_member(id,first_name,last_name,category,email,phone,registered_at) VALUES (:id,'Test','Član','REGULAR','test@example.test','','2026-01-01T00:00:00Z')").param("id",member).update();
        jdbc.sql("INSERT INTO member_account_link(id,member_id,issuer,subject,linked_at,linked_by,reference) VALUES (:id,:member,'test-issuer','test-subject',CURRENT_TIMESTAMP,'test','fixture')").param("id",UUID.randomUUID()).param("member",member).update();
        for (String position : List.of("PRESIDENT", "TREASURER")) {
            jdbc.sql("INSERT INTO organization_mandate(id,member_id,position_code,starts_on,ends_on,reference,voided) VALUES (:id,:member,:position,CURRENT_DATE - 5,CURRENT_DATE + 10,'fixture',FALSE)")
                    .param("id",UUID.randomUUID()).param("member",member).param("position",position).update();
        }
    }

    @Test void deduplicatesOverlappingGroupsAndRevealsOnlyAfterClose() {
        var input=new PollController.CreateInput("Anketa","test",OffsetDateTime.now().plusDays(1),
                List.of(new PollController.QuestionInput("Izbor",List.of("Da","Ne"),1,1)),
                List.of(new PollController.AudienceInput(PollController.AudienceType.ALL_MEMBERS,"ALL"),
                        new PollController.AudienceInput(PollController.AudienceType.BOARD,"IO"),
                        new PollController.AudienceInput(PollController.AudienceType.CATEGORY,"REGULAR")));
        var draft=polls.create(input,"sekretar");
        var opened=polls.open(draft.id(),"sekretar");
        assertThat(opened.eligible()).isEqualTo(1);
        assertThat(opened.majorityThreshold()).isEqualTo(1);
        UUID q=opened.questions().getFirst().id(); UUID option=opened.questions().getFirst().options().getFirst().id();
        var voted=polls.vote(opened.id(),List.of(new PollController.AnswerInput(q,List.of(option))),"OIDC:test-issuer#test-subject");
        assertThat(voted.questions().getFirst().options().getFirst().votes()).isNull();
        assertThatThrownBy(()->polls.vote(opened.id(),List.of(new PollController.AnswerInput(q,List.of(option))),"OIDC:test-issuer#test-subject"))
                .isInstanceOf(org.springframework.web.server.ResponseStatusException.class);
        var closed=polls.close(opened.id(),"sekretar");
        assertThat(closed.eligible()).isEqualTo(1); assertThat(closed.voted()).isEqualTo(1);
        assertThat(closed.majorityThreshold()).isEqualTo(1);
        assertThat(closed.questions().getFirst().options().getFirst().votes()).isEqualTo(1);
    }

    @Test void alumniAreNotEligibleForMemberVoting() {
        jdbc.sql("UPDATE portal_member SET category='ALUMNI' WHERE id=:id").param("id",member).update();
        var input=new PollController.CreateInput("Anketa","test",OffsetDateTime.now().plusDays(1),
                List.of(new PollController.QuestionInput("Izbor",List.of("Da","Ne"),1,1)),
                List.of(new PollController.AudienceInput(PollController.AudienceType.ALL_MEMBERS,"ALL")));
        var draft=polls.create(input,"sekretar");
        assertThatThrownBy(()->polls.open(draft.id(),"sekretar"))
                .isInstanceOf(org.springframework.web.server.ResponseStatusException.class)
                .extracting("statusCode").isEqualTo(org.springframework.http.HttpStatus.CONFLICT);
    }
}

