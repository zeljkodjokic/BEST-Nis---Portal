CREATE TABLE portal_member (
    id UUID PRIMARY KEY REFERENCES member_registration(admission_id),
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    category VARCHAR(20) NOT NULL CHECK (category IN ('YOUNG', 'REGULAR', 'ALUMNI', 'HONORARY')),
    email VARCHAR(254) NOT NULL DEFAULT '',
    phone VARCHAR(40) NOT NULL DEFAULT '',
    registered_at TIMESTAMP WITH TIME ZONE NOT NULL,
    version BIGINT NOT NULL DEFAULT 0
);
CREATE TABLE member_event (
    member_id UUID NOT NULL REFERENCES portal_member(id),
    version BIGINT NOT NULL,
    action VARCHAR(40) NOT NULL,
    category VARCHAR(20) NOT NULL,
    actor VARCHAR(200) NOT NULL,
    reference VARCHAR(300) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL,
    PRIMARY KEY (member_id, version)
);
INSERT INTO portal_member (id, first_name, last_name, category, registered_at)
SELECT r.admission_id, a.first_name, a.last_name, 'YOUNG', r.registered_at
FROM member_registration r JOIN admission a ON a.id = r.admission_id;
INSERT INTO member_event (member_id, version, action, category, actor, reference, created_at)
SELECT r.admission_id, 0, 'REGISTERED', 'YOUNG', r.registered_by, r.decision_reference, r.registered_at
FROM member_registration r;
CREATE INDEX member_name_idx ON portal_member(last_name, first_name, id);
