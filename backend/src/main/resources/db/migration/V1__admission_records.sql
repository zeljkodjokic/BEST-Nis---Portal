CREATE TABLE admission (
    id UUID PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    description VARCHAR(2000) NOT NULL,
    stage VARCHAR(30) NOT NULL CHECK (stage IN ('APPLICANT', 'OBSERVER', 'IO_PENDING', 'READY_FOR_REGISTER', 'MEMBER', 'REJECTED')),
    version BIGINT NOT NULL DEFAULT 0,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL
);
CREATE TABLE admission_event (
    id UUID PRIMARY KEY,
    admission_id UUID NOT NULL REFERENCES admission(id),
    version BIGINT NOT NULL,
    action VARCHAR(40) NOT NULL,
    actor VARCHAR(200) NOT NULL,
    decision_reference VARCHAR(300) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL,
    UNIQUE (admission_id, version)
);
CREATE TABLE member_registration (
    admission_id UUID PRIMARY KEY REFERENCES admission(id),
    registered_at TIMESTAMP WITH TIME ZONE NOT NULL,
    registered_by VARCHAR(200) NOT NULL,
    decision_reference VARCHAR(300) NOT NULL
);
CREATE INDEX admission_created_idx ON admission(created_at, id);
