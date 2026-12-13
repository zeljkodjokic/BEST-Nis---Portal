CREATE TABLE hr_voting_entitlement (
    id UUID PRIMARY KEY,
    department_membership_id UUID NOT NULL REFERENCES department_membership(id),
    starts_on DATE NOT NULL,
    ends_on DATE,
    reference VARCHAR(300) NOT NULL,
    voided BOOLEAN NOT NULL DEFAULT FALSE,
    version BIGINT NOT NULL DEFAULT 0,
    CHECK (ends_on IS NULL OR ends_on > starts_on)
);
CREATE INDEX hr_voting_membership_idx ON hr_voting_entitlement(department_membership_id, starts_on, ends_on);

CREATE TABLE hr_voting_event (
    entity_id UUID NOT NULL REFERENCES hr_voting_entitlement(id),
    version BIGINT NOT NULL,
    action VARCHAR(20) NOT NULL CHECK (action IN ('GRANTED', 'ENDED', 'VOIDED')),
    actor VARCHAR(200) NOT NULL,
    reference VARCHAR(300) NOT NULL,
    starts_on DATE NOT NULL,
    ends_on DATE,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL,
    PRIMARY KEY (entity_id, version)
);
