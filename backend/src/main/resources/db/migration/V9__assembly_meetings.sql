CREATE TABLE assembly_meeting (
    id UUID PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    meeting_type VARCHAR(20) NOT NULL CHECK (meeting_type IN ('ORDINARY', 'EXTRAORDINARY', 'VIRTUAL')),
    scheduled_at TIMESTAMP WITH TIME ZONE NOT NULL,
    location VARCHAR(250) NOT NULL DEFAULT '',
    status VARCHAR(20) NOT NULL CHECK (status IN ('DRAFT', 'ANNOUNCED', 'CANCELLED', 'COMPLETED')),
    notice_reference VARCHAR(300),
    cancellation_reference VARCHAR(300),
    created_by VARCHAR(800) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL,
    version BIGINT NOT NULL DEFAULT 0,
    CHECK (status <> 'ANNOUNCED' OR notice_reference IS NOT NULL)
);

CREATE TABLE assembly_agenda_item (
    id UUID PRIMARY KEY,
    meeting_id UUID NOT NULL REFERENCES assembly_meeting(id) ON DELETE CASCADE,
    position INTEGER NOT NULL,
    title VARCHAR(200) NOT NULL,
    description VARCHAR(2000) NOT NULL DEFAULT '',
    created_by VARCHAR(800) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL,
    UNIQUE (meeting_id, position)
);

CREATE INDEX assembly_meeting_schedule_idx ON assembly_meeting(status, scheduled_at);
CREATE INDEX assembly_agenda_meeting_idx ON assembly_agenda_item(meeting_id, position);
