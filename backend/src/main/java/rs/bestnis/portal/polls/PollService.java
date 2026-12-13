package rs.bestnis.portal.polls;

import java.time.OffsetDateTime;
import java.time.LocalDate;
import java.time.ZoneId;
import java.time.ZoneOffset;
import java.util.*;
import org.springframework.http.HttpStatus;
import org.springframework.jdbc.core.simple.JdbcClient;
import org.springframework.dao.DuplicateKeyException;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.web.server.ResponseStatusException;

@Service
public class PollService {
    private final JdbcClient jdbc;
    public PollService(JdbcClient jdbc) { this.jdbc = jdbc; }

    @Transactional
    public Detail create(PollController.CreateInput in, String actor) {
        if (in.questions().stream().anyMatch(q -> q.options().stream().map(String::strip).distinct().count() != q.options().size()
                || q.options().stream().anyMatch(String::isBlank) || q.options().size() < 2 || q.minChoices() < 1
                || q.minChoices() > q.maxChoices() || q.maxChoices() > q.options().size())) bad("Proverite jedinstvene opcije i dozvoljeni broj izbora za svako pitanje.");
        validateAudience(in.audience());
        UUID id = UUID.randomUUID(); var now = OffsetDateTime.now(ZoneOffset.UTC);
        jdbc.sql("INSERT INTO poll (id,title,description,created_by,status,closes_at,created_at) VALUES (:id,:title,:description,:actor,'DRAFT',:close,:now)")
                .param("id",id).param("title",in.title().strip()).param("description",Objects.requireNonNullElse(in.description(),"").strip())
                .param("actor",actor).param("close",in.closesAt()).param("now",now).update();
        for (var r : in.audience()) jdbc.sql("INSERT INTO poll_audience_rule (poll_id,rule_type,rule_value) VALUES (:id,:type,:value)")
                .param("id",id).param("type",r.type().name()).param("value",canonical(r.type(),r.value())).update();
        int pos=0;
        for (var q : in.questions()) {
            UUID qid=UUID.randomUUID(); jdbc.sql("INSERT INTO poll_question (id,poll_id,position,prompt,min_choices,max_choices) VALUES (:id,:poll,:pos,:prompt,:min,:max)")
                    .param("id",qid).param("poll",id).param("pos",pos++).param("prompt",q.prompt().strip()).param("min",q.minChoices()).param("max",q.maxChoices()).update();
            int op=0; for (String label : q.options()) jdbc.sql("INSERT INTO poll_option (id,question_id,position,label) VALUES (:id,:question,:pos,:label)")
                    .param("id",UUID.randomUUID()).param("question",qid).param("pos",op++).param("label",label.strip()).update();
        }
        return get(id,actor);
    }

    @Transactional
    public Detail open(UUID id,String actor) {
        var p=poll(id); if(!p.createdBy().equals(actor)) forbidden();
        if(!p.status().equals("DRAFT")) conflict("Anketa više nije u nacrtu.");
        if(!OffsetDateTime.now(ZoneOffset.UTC).isBefore(p.closesAt())) conflict("Rok ankete mora biti u budućnosti.");
        var qs=questions(id); if(qs.isEmpty()) bad("Anketa mora imati najmanje jedno pitanje.");
        var rules=jdbc.sql("SELECT rule_type,rule_value FROM poll_audience_rule WHERE poll_id=:id ORDER BY rule_type,rule_value")
                .param("id",id).query(AudienceRow.class).list();
        if(rules.isEmpty()) bad("Anketa mora imati birački skup.");
        Set<UUID> eligible=new TreeSet<>(); for(var rule:rules) eligible.addAll(resolve(rule));
        if(eligible.isEmpty()) conflict("Izabrani birački skup nema podobnih članova.");
        for(UUID member:eligible) jdbc.sql("INSERT INTO poll_voter (poll_id,member_id) VALUES (:poll,:member)").param("poll",id).param("member",member).update();
        jdbc.sql("UPDATE poll SET status='OPEN',opens_at=:now WHERE id=:id AND status='DRAFT'").param("id",id).param("now",OffsetDateTime.now(ZoneOffset.UTC)).update();
        return get(id,actor);
    }

    @Transactional
    public Detail vote(UUID id,List<PollController.AnswerInput> answers,String actor) {
        var p=poll(id); ensureOpen(p);
        UUID member=memberFor(actor);
        if(jdbc.sql("SELECT COUNT(*) FROM poll_voter WHERE poll_id=:poll AND member_id=:member").param("poll",id).param("member",member).query(Long.class).single()==0) forbidden();
        if(jdbc.sql("SELECT COUNT(*) FROM poll_ballot WHERE poll_id=:poll AND member_id=:member").param("poll",id).param("member",member).query(Long.class).single()>0) conflict("Glas je već predat.");
        Map<UUID,PollController.AnswerInput> submitted=new HashMap<>();
        for(var a:answers) if(submitted.put(a.questionId(),a)!=null) bad("Pitanje je navedeno više puta.");
        var questions=questions(id); if(submitted.size()!=questions.size()) bad("Potrebni su odgovori na sva pitanja.");
        UUID ballot=member;
        try { jdbc.sql("INSERT INTO poll_ballot (poll_id,member_id,submitted_at) VALUES (:poll,:member,:now)").param("poll",id).param("member",ballot).param("now",OffsetDateTime.now(ZoneOffset.UTC)).update(); }
        catch (DuplicateKeyException ex) { conflict("Glas je već predat."); }
        for(var q:questions) {
            var a=submitted.get(q.id()); if(a==null) bad("Nedostaje odgovor na pitanje.");
            Set<UUID> choices=new HashSet<>(a.optionIds()); if(choices.size()!=a.optionIds().size() || choices.size()<q.minChoices() || choices.size()>q.maxChoices()) bad("Broj izabranih opcija nije dozvoljen.");
            for(UUID option:choices) {
                long count=jdbc.sql("SELECT COUNT(*) FROM poll_option WHERE id=:option AND question_id=:question").param("option",option).param("question",q.id()).query(Long.class).single();
                if(count!=1) bad("Opcija ne pripada ovom pitanju.");
                jdbc.sql("INSERT INTO poll_vote (poll_id,member_id,question_id,option_id) VALUES (:poll,:member,:question,:option)").param("poll",id).param("member",ballot).param("question",q.id()).param("option",option).update();
            }
        }
        return get(id,actor);
    }

    @Transactional public Detail close(UUID id,String actor) {
        var p=poll(id); if(!p.createdBy().equals(actor) && !hasRole(actor,"IO")) forbidden();
        if(!p.status().equals("OPEN")) conflict("Anketa nije otvorena.");
        jdbc.sql("UPDATE poll SET status='CLOSED',published_at=:now WHERE id=:id AND status='OPEN'").param("id",id).param("now",OffsetDateTime.now(ZoneOffset.UTC)).update(); return get(id,actor);
    }
    @Transactional public Detail cancel(UUID id,String actor) {
        var p=poll(id); if(!p.createdBy().equals(actor)) forbidden();
        if(!Set.of("DRAFT","OPEN").contains(p.status())) conflict("Anketu više nije moguće otkazati.");
        jdbc.sql("UPDATE poll SET status='CANCELLED' WHERE id=:id").param("id",id).update(); return get(id,actor);
    }
    public List<Summary> list(String actor) {
        UUID member=memberForOrNull(actor);
        if(member==null) return jdbc.sql("SELECT id,title,description,status,closes_at AS closesAt,created_by AS createdBy,(SELECT COUNT(*) FROM poll_voter v WHERE v.poll_id=p.id) AS eligible,(SELECT COUNT(*) FROM poll_ballot b WHERE b.poll_id=p.id) AS voted FROM poll p WHERE created_by=:actor ORDER BY created_at DESC")
                .param("actor",actor).query(Summary.class).list();
        return jdbc.sql("SELECT DISTINCT p.id,p.title,p.description,p.status,p.closes_at AS closesAt,p.created_by AS createdBy,(SELECT COUNT(*) FROM poll_voter v WHERE v.poll_id=p.id) AS eligible,(SELECT COUNT(*) FROM poll_ballot b WHERE b.poll_id=p.id) AS voted FROM poll p LEFT JOIN poll_voter v ON v.poll_id=p.id WHERE p.created_by=:actor OR (p.status IN ('OPEN','CLOSED') AND v.member_id=:member) ORDER BY p.closes_at DESC")
                .param("actor",actor).param("member",member).query(Summary.class).list();
    }
    public Detail get(UUID id,String actor) {
        var p=poll(id); UUID member=memberForOrNull(actor); boolean creator=p.createdBy().equals(actor);
        if(!creator && (member==null || p.status().equals("DRAFT") || jdbc.sql("SELECT COUNT(*) FROM poll_voter WHERE poll_id=:poll AND member_id=:member").param("poll",id).param("member",member).query(Long.class).single()==0)) forbidden();
        boolean results=p.status().equals("CLOSED");
        boolean countsVisible=results || p.status().equals("OPEN");
        var voters=countsVisible?jdbc.sql("SELECT COUNT(*) FROM poll_voter WHERE poll_id=:id").param("id",id).query(Long.class).single():null;
        var submitted=countsVisible?jdbc.sql("SELECT COUNT(*) FROM poll_ballot WHERE poll_id=:id").param("id",id).query(Long.class).single():null;
        var qs=questions(id).stream().map(q->{var opts=jdbc.sql("SELECT id,label FROM poll_option WHERE question_id=:q ORDER BY position").param("q",q.id()).query(Option.class).list();
            var counts=results?jdbc.sql("SELECT option_id AS optionId,COUNT(*) AS votes FROM poll_vote WHERE question_id=:q GROUP BY option_id").param("q",q.id()).query(CountRow.class).list():List.<CountRow>of();
            Map<UUID,Long> byId=new HashMap<>(); counts.forEach(c->byId.put(c.optionId(),c.votes()));
            return new Question(q.id(),q.prompt(),q.minChoices(),q.maxChoices(),opts.stream().map(o->new ResultOption(o.id(),o.label(),results?byId.getOrDefault(o.id(),0L):null)).toList());}).toList();
        boolean voted=member!=null && jdbc.sql("SELECT COUNT(*) FROM poll_ballot WHERE poll_id=:poll AND member_id=:member").param("poll",id).param("member",member).query(Long.class).single()>0;
        Long majorityThreshold = voters == null ? null : voters / 2 + 1;
        return new Detail(id,p.title(),p.description(),p.status(),p.createdBy(),p.closesAt(),countsVisible?voters:null,countsVisible?submitted:null,majorityThreshold,voted,creator,qs);
    }

    private Set<UUID> resolve(AudienceRow r) {
        String type=r.ruleType(),value=r.ruleValue();
        LocalDate today=LocalDate.now(ZoneId.of("Europe/Belgrade"));
        if(type.equals("ALL_MEMBERS")) return ids("SELECT pm.id FROM portal_member pm WHERE pm.category IN ('YOUNG','REGULAR') AND EXISTS (SELECT 1 FROM member_account_link l WHERE l.member_id=pm.id)");
        if(type.equals("CATEGORY")) return ids("SELECT pm.id FROM portal_member pm WHERE pm.category=:value AND EXISTS (SELECT 1 FROM member_account_link l WHERE l.member_id=pm.id)",value);
        if(type.equals("PERSON")) return ids("SELECT pm.id FROM portal_member pm WHERE pm.id=:id AND pm.category IN ('YOUNG','REGULAR') AND EXISTS (SELECT 1 FROM member_account_link l WHERE l.member_id=pm.id)",UUID.fromString(value));
        if(type.equals("BOARD")) return ids("SELECT DISTINCT m.member_id FROM organization_mandate m JOIN organization_position p ON p.code=m.position_code JOIN portal_member pm ON pm.id=m.member_id WHERE pm.category IN ('YOUNG','REGULAR') AND p.board=:value AND m.starts_on<=:today AND m.ends_on>:today AND NOT m.voided AND EXISTS (SELECT 1 FROM member_account_link l WHERE l.member_id=pm.id)",value,today);
        if(type.equals("DEPARTMENT")) return ids("SELECT DISTINCT d.member_id FROM department_membership d JOIN portal_member pm ON pm.id=d.member_id WHERE pm.category IN ('YOUNG','REGULAR') AND d.department=:value AND d.starts_on<=:today AND (d.ends_on IS NULL OR d.ends_on>:today) AND NOT d.voided AND EXISTS (SELECT 1 FROM member_account_link l WHERE l.member_id=pm.id)",value,today);
        return Set.of();
    }
    private Set<UUID> ids(String sql){return new LinkedHashSet<>(jdbc.sql(sql).query(UUID.class).list());}
    private Set<UUID> ids(String sql,Object val){return new LinkedHashSet<>(jdbc.sql(sql).param(sql.contains(":id")?"id":"value",val).query(UUID.class).list());}
    private Set<UUID> ids(String sql,Object value,LocalDate today){return new LinkedHashSet<>(jdbc.sql(sql).param("value",value).param("today",today).query(UUID.class).list());}
    private void validateAudience(List<PollController.AudienceInput> rs){for(var r:rs){String v=canonical(r.type(),r.value());switch(r.type()){
        case ALL_MEMBERS -> {if(!v.equals("ALL")) bad("Nevažeća oznaka publike.");}
        case CATEGORY -> {if(!Set.of("YOUNG","REGULAR","ALUMNI","HONORARY").contains(v)) bad("Nepoznata kategorija članstva.");}
        case BOARD -> {if(!Set.of("IO","NO").contains(v)) bad("Nepoznat organ.");}
        case DEPARTMENT -> {if(!Set.of("CR","PR","HR","IT").contains(v)) bad("Nepoznat departman.");}
        case PERSON -> {try{UUID.fromString(v);}catch(Exception ex){bad("Nevažeći ID člana.");}}
    }}}
    private String canonical(PollController.AudienceType t,String v){if(t==PollController.AudienceType.ALL_MEMBERS)return "ALL"; if(t==PollController.AudienceType.PERSON)return v.strip(); return v.strip().toUpperCase(Locale.ROOT);}
    private UUID memberFor(String actor){UUID id=memberForOrNull(actor);if(id==null)forbidden();return id;}
    private UUID memberForOrNull(String actor){
        if(actor.startsWith("OIDC:")){int separator=actor.indexOf('#',5);if(separator<0)return null;return jdbc.sql("SELECT member_id FROM member_account_link WHERE issuer=:issuer AND subject=:subject")
                .param("issuer",actor.substring(5,separator)).param("subject",actor.substring(separator+1)).query(UUID.class).optional().orElse(null);}
        return jdbc.sql("SELECT member_id FROM member_account_link WHERE subject=:actor").param("actor",actor).query(UUID.class).optional().orElse(null);
    }
    private boolean hasRole(String actor,String role){if(actor.equalsIgnoreCase(role))return true;UUID member=memberForOrNull(actor);if(member==null)return false;return jdbc.sql("SELECT COUNT(*) FROM organization_mandate m JOIN organization_position p ON p.code=m.position_code WHERE m.member_id=:member AND m.starts_on<=CURRENT_DATE AND m.ends_on>CURRENT_DATE AND NOT m.voided AND p.board=:role").param("member",member).param("role",role).query(Long.class).single()>0;}
    private PollRow poll(UUID id){var p=jdbc.sql("SELECT id,title,description,created_by AS createdBy,status,closes_at AS closesAt FROM poll WHERE id=:id").param("id",id).query(PollRow.class).optional().orElseThrow(()->new ResponseStatusException(HttpStatus.NOT_FOUND,"Anketa nije pronađena."));if(p.status().equals("OPEN")&&!OffsetDateTime.now(ZoneOffset.UTC).isBefore(p.closesAt())){jdbc.sql("UPDATE poll SET status='CLOSED',published_at=:now WHERE id=:id AND status='OPEN'").param("id",id).param("now",OffsetDateTime.now(ZoneOffset.UTC)).update();return new PollRow(p.id(),p.title(),p.description(),p.createdBy(),"CLOSED",p.closesAt());}return p;}
    private void ensureOpen(PollRow p){if(!p.status().equals("OPEN")||!OffsetDateTime.now(ZoneOffset.UTC).isBefore(p.closesAt())){if(p.status().equals("OPEN"))jdbc.sql("UPDATE poll SET status='CLOSED',published_at=:now WHERE id=:id").param("id",p.id()).param("now",OffsetDateTime.now(ZoneOffset.UTC)).update();throw new ResponseStatusException(HttpStatus.CONFLICT,"Rok za glasanje je istekao ili je anketa zatvorena.");}}
    private List<QuestionRow> questions(UUID id){return jdbc.sql("SELECT id,prompt,min_choices AS minChoices,max_choices AS maxChoices FROM poll_question WHERE poll_id=:id ORDER BY position").param("id",id).query(QuestionRow.class).list();}
    private static void bad(String s){throw new ResponseStatusException(HttpStatus.BAD_REQUEST,s);} private static void forbidden(){throw new ResponseStatusException(HttpStatus.FORBIDDEN,"Nemate pristup ovoj anketi.");} private static void conflict(String s){throw new ResponseStatusException(HttpStatus.CONFLICT,s);}
    public record Summary(UUID id,String title,String description,String status,OffsetDateTime closesAt,String createdBy,Long eligible,Long voted){}
    public record Detail(UUID id,String title,String description,String status,String createdBy,OffsetDateTime closesAt,Long eligible,Long voted,Long majorityThreshold,boolean hasVoted,boolean creator,List<Question> questions){}
    public record Question(UUID id,String prompt,int minChoices,int maxChoices,List<ResultOption> options){}
    public record ResultOption(UUID id,String label,Long votes){} private record Option(UUID id,String label){} private record CountRow(UUID optionId,long votes){}
    private record PollRow(UUID id,String title,String description,String createdBy,String status,OffsetDateTime closesAt){}
    private record QuestionRow(UUID id,String prompt,int minChoices,int maxChoices){} private record AudienceRow(String ruleType,String ruleValue){}
}
