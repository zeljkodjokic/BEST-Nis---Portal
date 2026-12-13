CREATE TABLE member_account_link (
    id UUID PRIMARY KEY,
    member_id UUID NOT NULL UNIQUE REFERENCES portal_member(id),
    issuer VARCHAR(500) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    linked_at TIMESTAMP WITH TIME ZONE NOT NULL,
    linked_by VARCHAR(200) NOT NULL,
    reference VARCHAR(300) NOT NULL,
    version BIGINT NOT NULL DEFAULT 0,
    UNIQUE (issuer, subject)
);

CREATE TABLE member_account_event (
    id UUID PRIMARY KEY,
    member_id UUID NOT NULL REFERENCES portal_member(id),
    action VARCHAR(20) NOT NULL CHECK (action IN ('LINKED', 'UNLINKED')),
    issuer VARCHAR(500) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    actor VARCHAR(800) NOT NULL,
    reference VARCHAR(300) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL
);
CREATE INDEX member_account_event_member_idx ON member_account_event(member_id, created_at);
