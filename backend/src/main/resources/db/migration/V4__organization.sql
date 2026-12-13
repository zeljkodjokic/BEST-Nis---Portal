CREATE TABLE organization_guard (id INTEGER PRIMARY KEY CHECK (id = 1));
INSERT INTO organization_guard (id) VALUES (1);
CREATE TABLE organization_position (
    code VARCHAR(30) PRIMARY KEY,
    board VARCHAR(2) NOT NULL CHECK (board IN ('IO', 'NO')),
    label VARCHAR(100) NOT NULL,
    department VARCHAR(2) UNIQUE
);
INSERT INTO organization_position (code, board, label, department) VALUES
('PRESIDENT', 'IO', 'Predsednik', NULL),
('SECRETARY', 'IO', 'Sekretar', NULL),
('TREASURER', 'IO', 'Blagajnik', NULL),
('VP_CR', 'IO', 'Potpredsednik za odnose sa kompanijama', 'CR'),
('VP_PR', 'IO', 'Potpredsednik za odnose sa javnošću', 'PR'),
('VP_HR', 'IO', 'Potpredsednik za ljudske resurse', 'HR'),
('VP_IT', 'IO', 'Potpredsednik za informacione tehnologije', 'IT'),
('NO_1', 'NO', 'Član NO — mesto 1', NULL),
('NO_2', 'NO', 'Član NO — mesto 2', NULL),
('NO_3', 'NO', 'Član NO — mesto 3', NULL);

CREATE TABLE organization_mandate (
    id UUID PRIMARY KEY,
    member_id UUID NOT NULL REFERENCES portal_member(id),
    position_code VARCHAR(30) NOT NULL REFERENCES organization_position(code),
    starts_on DATE NOT NULL,
    ends_on DATE NOT NULL,
    reference VARCHAR(300) NOT NULL,
    voided BOOLEAN NOT NULL DEFAULT FALSE,
    version BIGINT NOT NULL DEFAULT 0,
    CHECK (ends_on > starts_on)
);
CREATE INDEX mandate_member_idx ON organization_mandate(member_id, starts_on, ends_on);
CREATE INDEX mandate_position_idx ON organization_mandate(position_code, starts_on, ends_on);

CREATE TABLE department_membership (
    id UUID PRIMARY KEY,
    member_id UUID NOT NULL REFERENCES portal_member(id),
    department VARCHAR(2) NOT NULL CHECK (department IN ('CR', 'PR', 'HR', 'IT')),
    starts_on DATE NOT NULL,
    ends_on DATE,
    approving_mandate_id UUID NOT NULL REFERENCES organization_mandate(id),
    reference VARCHAR(300) NOT NULL,
    voided BOOLEAN NOT NULL DEFAULT FALSE,
    version BIGINT NOT NULL DEFAULT 0,
    CHECK (ends_on IS NULL OR ends_on > starts_on)
);
CREATE INDEX department_member_idx ON department_membership(member_id, department, starts_on, ends_on);
CREATE TABLE organization_event (
    entity_id UUID NOT NULL,
    version BIGINT NOT NULL,
    entity_type VARCHAR(20) NOT NULL CHECK (entity_type IN ('MANDATE', 'DEPARTMENT')),
    member_id UUID NOT NULL REFERENCES portal_member(id),
    action VARCHAR(20) NOT NULL,
    actor VARCHAR(200) NOT NULL,
    assignment_code VARCHAR(30) NOT NULL,
    starts_on DATE NOT NULL,
    ends_on DATE,
    reference VARCHAR(300) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL,
    PRIMARY KEY (entity_id, version)
);
