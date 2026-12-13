CREATE TABLE poll (
    id UUID PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    description VARCHAR(2000) NOT NULL DEFAULT '',
    created_by VARCHAR(200) NOT NULL,
    status VARCHAR(20) NOT NULL CHECK (status IN ('DRAFT', 'OPEN', 'CLOSED', 'CANCELLED')),
    opens_at TIMESTAMP WITH TIME ZONE,
    closes_at TIMESTAMP WITH TIME ZONE NOT NULL,
    published_at TIMESTAMP WITH TIME ZONE,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL,
    CHECK (status <> 'OPEN' OR opens_at IS NOT NULL)
);
CREATE TABLE poll_audience_rule (
    poll_id UUID NOT NULL REFERENCES poll(id) ON DELETE CASCADE,
    rule_type VARCHAR(30) NOT NULL CHECK (rule_type IN ('ALL_MEMBERS', 'CATEGORY', 'BOARD', 'DEPARTMENT', 'PERSON')),
    rule_value VARCHAR(40) NOT NULL,
    PRIMARY KEY (poll_id, rule_type, rule_value)
);
CREATE TABLE poll_voter (
    poll_id UUID NOT NULL REFERENCES poll(id) ON DELETE CASCADE,
    member_id UUID NOT NULL REFERENCES portal_member(id),
    PRIMARY KEY (poll_id, member_id)
);
CREATE TABLE poll_question (
    id UUID PRIMARY KEY,
    poll_id UUID NOT NULL REFERENCES poll(id) ON DELETE CASCADE,
    position INTEGER NOT NULL,
    prompt VARCHAR(500) NOT NULL,
    min_choices INTEGER NOT NULL,
    max_choices INTEGER NOT NULL,
    UNIQUE (poll_id, position),
    CHECK (min_choices >= 0 AND max_choices >= min_choices AND max_choices > 0)
);
CREATE TABLE poll_option (
    id UUID PRIMARY KEY,
    question_id UUID NOT NULL REFERENCES poll_question(id) ON DELETE CASCADE,
    position INTEGER NOT NULL,
    label VARCHAR(200) NOT NULL,
    UNIQUE (question_id, position),
    UNIQUE (question_id, id)
);
CREATE TABLE poll_ballot (
    poll_id UUID NOT NULL REFERENCES poll(id) ON DELETE CASCADE,
    member_id UUID NOT NULL REFERENCES portal_member(id),
    submitted_at TIMESTAMP WITH TIME ZONE NOT NULL,
    PRIMARY KEY (poll_id, member_id)
);
CREATE TABLE poll_vote (
    poll_id UUID NOT NULL,
    member_id UUID NOT NULL,
    question_id UUID NOT NULL REFERENCES poll_question(id),
    option_id UUID NOT NULL,
    PRIMARY KEY (poll_id, member_id, question_id, option_id),
    FOREIGN KEY (poll_id, member_id) REFERENCES poll_ballot(poll_id, member_id) ON DELETE CASCADE,
    FOREIGN KEY (question_id, option_id) REFERENCES poll_option(question_id, id)
);
CREATE INDEX poll_status_close_idx ON poll(status, closes_at);
