CREATE TABLE member_account_invitation (
    member_id UUID PRIMARY KEY REFERENCES portal_member(id),
    token_hash VARCHAR(64) NOT NULL UNIQUE,
    expires_at TIMESTAMP WITH TIME ZONE NOT NULL,
    issued_at TIMESTAMP WITH TIME ZONE NOT NULL,
    issued_by VARCHAR(200) NOT NULL,
    reference VARCHAR(300) NOT NULL
);
