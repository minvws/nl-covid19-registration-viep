-- Datum : 30-05-2021
-- Waarom : Setup hkvi_db users
-- Wie   : Rob


do $$
<<first_block>>
declare
  ln_count integer := 0;
begin
   -- Check if user exists

   select count(*)
   into ln_count
   from pg_user
   where usename = 'viep';

   if ln_count = 0 then
     CREATE user viep password 'viep';
   end if;

   select count(*)
   into ln_count
   from pg_roles
   where rolname = 'viep_dba';

   if ln_count = 0 then
     CREATE role viep_dba ;
   end if;


end first_block $$;


GRANT CONNECT ON DATABASE viep_db to viep;
-- Datum  : 08-12-2022
-- Waarom : Initial setup
-- Wie    : joshua@noxlogic.nl

create sequence users_id_seq;
alter sequence users_id_seq owner to viep_dba;


create table users
(
    id                        bigint  default nextval('users_id_seq'::regclass) not null
        constraint users_pkey
            primary key,
    name                      varchar(255) not null,
    email                     varchar(255) not null
        constraint users_email_unique
            unique,
    email_verified_at         timestamp(0),
    password_updated_at       timestamp(0),
    last_login_at             timestamp(0),
    password                  varchar(255) not null,
    remember_token            varchar(100),
    created_at                timestamp(0),
    updated_at                timestamp(0),
    two_factor_secret         text,
    two_factor_recovery_codes text,
    active                    boolean default true not null,
    roles                     json,
    created_by                bigint
        constraint users_created_by_foreign
            references users,
    downloaded_at             timestamp(0),
    uuid                      uuid,
    address                   text,
    ampcode                   varchar(255)
        constraint users_ampcode_unique
            unique,
    admin_created_by          uuid,
    authorized_until          timestamp(0),
    last_active_at            timestamp(0)
);

alter table users
    owner to viep_dba;


alter sequence users_id_seq owned by users.id;

grant all on users_id_seq to viep;
grant all on users to viep;
-- Datum  : 08-12-2022
-- Waarom : Initial setup
-- Wie    : joshua@noxlogic.nl

create table credentials
(
    id         uuid not null
        constraint credentials_pkey
            primary key,
    amp_code   text not null,
    twofa_url  text not null,
    password   text not null,
    user_id    bigint
        constraint credentials_user_id_foreign
            references users,
    created_at timestamp(0),
    updated_at timestamp(0)
);

alter table credentials
    owner to viep_dba;

grant all on credentials to viep;
-- Datum : 21-07-2021
-- Waarom : Create/update release table
-- Wie   : DBA / DEVOPS / DEVELOPMENT

create table deploy_releases
(
        version varchar(255),
        deployed_at timestamp default now()
);

alter table deploy_releases owner to viep_dba;
-- Datum  : 08-12-2022
-- Waarom : Initial setup
-- Wie    : joshua@noxlogic.nl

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
    owner to viep_dba;

create index sessions_last_activity_index
    on viep_sessions (last_activity);

create index sessions_user_id_index
    on viep_sessions (user_id);

grant all on viep_sessions to viep;
-- Datum  : 08-12-2022
-- Waarom : Initial setup
-- Wie    : joshua@noxlogic.nl

create sequence brba_users_id_seq;
alter sequence brba_users_id_seq owner to viep_dba;


create table brba_users
(
    id                        bigint  default nextval('brba_users_id_seq'::regclass) not null
        constraint brba_users_pkey
            primary key,
    name                      varchar(255) not null,
    email                     varchar(255) not null
        constraint brba_users_email_unique
            unique,
    created_at                timestamp(0),
    updated_at                timestamp(0),
    two_factor_secret         text,
    two_factor_recovery_codes text,
    active                    boolean default true not null,
    agbcode                   varchar(255),
    roles                     json,
    created_by                bigint
        constraint brba_users_created_by_foreign
            references brba_users,
    downloaded_at             timestamp(0),
    uuid                      uuid,
    address                   text,
    ampcode                   varchar(255)
        constraint brba_users_ampcode_unique
            unique,
    admin_created_by          uuid,
    authorized_until          timestamp(0),
    last_active_at            timestamp(0),
    screening_success         boolean default false not null,   -- true when the screening has been successfully completed
    screen_completed_at       timestamp(0),                     -- only set when the screening is completed, either successful or not
    synced_to_frontend        boolean default false not null    -- true when the user has been synced to the frontend
);

alter table brba_users owner to viep_dba;

alter sequence brba_users_id_seq owned by brba_users.id;

grant all on brba_users to viep;
-- Datum  : 08-12-2022
-- Waarom : Initial setup
-- Wie    : joshua@noxlogic.nl

create table brba_credentials
(
    id         uuid not null
        constraint brba_credentials_pkey
            primary key,
    amp_code   text not null,
    twofa_url  text not null,
    password   text not null,
    user_id    bigint
        constraint brba_credentials_user_id_foreign
            references brba_users,
    created_at timestamp(0),
    updated_at timestamp(0)
);

alter table brba_credentials owner to viep_dba;

grant all on brba_credentials to viep;
-- Datum : 12-12-2022
-- Waarom : Permissions for sequence
-- Wie : Joshua

grant all on sequence public.brba_users_id_seq to viep;
-- Datum : 21-07-2021
-- Waarom : Create/update release table
-- Wie   : DBA / DEVOPS / DEVELOPMENT

grant select  on deploy_releases to viep;-- Datum : 20-12-2022
-- Waarom : Create screening tables
-- Wie   : Joshua

create table screening
(
    id           serial
        primary key,
    name         varchar(255) not null,
    email        varchar(255) not null,
    organisation varchar(255) not null,
    status       varchar(255) not null
        constraint screening_status_check
            check ((status)::text = ANY
                   (ARRAY [('pending'::character varying)::text, ('first'::character varying)::text, ('second'::character varying)::text, ('approved'::character varying)::text, ('rejected'::character varying)::text])),
    created_at   timestamp(0),
    updated_at   timestamp(0)
);

alter table screening owner to viep_dba;

create table screening_history
(
    id           serial
        primary key,
    user_id      bigint       not null
        constraint screening_history_user_id_foreign
            references users,
    screening_id bigint       not null
        constraint screening_history_screening_id_foreign
            references screening,
    remark       text         not null,
    action       varchar(255) not null,
    created_at   timestamp(0),
    updated_at   timestamp(0)
);

alter table screening_history owner to viep_dba;

grant all on screening_history to viep;
grant all on screening to viep;

-- Datum : 21-12-2022
-- Waarom : Creating extra fields in screening table
-- Wie   : Joshua

alter table screening add request_id uuid;
alter table screening add request_data json;

-- Datum : 22-12-2022
-- Wie : Joshua
-- Waarom : Grant permissions to sequence

-- --------------------------------------------------------------------

grant all  on sequence screening_id_seq to viep;
-- Datum : 30-12-2022
-- Wie : Joshua
-- Waarom : Grant permissions to sequence history table

-- --------------------------------------------------------------------

grant all  on sequence screening_history_id_seq to viep;
