create table viep_sessions
(
    id            varchar(255) not null
        primary key,
    user_id       bigint,
    ip_address    inet,
    payload       text         not null,
    user_agent     text         not null,
    last_activity integer      not null
);

alter table viep_sessions
    owner to frontend_dba;

create index sessions_last_activity_index
    on viep_sessions (last_activity);

create index sessions_user_id_index
    on viep_sessions (user_id);

