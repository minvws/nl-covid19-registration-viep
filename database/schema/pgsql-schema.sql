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
-- Datum : 05-01-2023
-- Wie : Joshua
-- Waarom : Added response data

-- --------------------------------------------------------------------

alter table screening add response_data json;
-- Datum : 11-01-2023
-- Wie : Joshua
-- Waarom : Changed the 'pending' status to 'new'

-- --------------------------------------------------------------------

alter table screening
    drop constraint screening_status_check;

-- After removing the status check, we can rename any pending statuses to new
update screening set status='new' where status like 'pending';

alter table screening
    add constraint screening_status_check
        check ((status)::text = ANY
               (ARRAY [('new'::character varying)::text, ('first'::character varying)::text, ('second'::character varying)::text, ('approved'::character varying)::text, ('rejected'::character varying)::text]));
-- Datum : 11-01-2023
-- Wie : Mario
-- Waarom : Added general notifications tables

-- --------------------------------------------------------------------
CREATE SEQUENCE public.general_notifications_id_seq
  START WITH 1
  INCREMENT BY 1
  NO MINVALUE
  NO MAXVALUE
  CACHE 1;

CREATE TABLE general_notifications
(
  id bigint NOT NULL DEFAULT nextval('public.general_notifications_id_seq'::regclass),
  title character varying(255) not null,
  description text,
  internal_note text,
  category character varying(255),
  notification_class character varying(255),
  start_date timestamp(0) without time zone,
  end_date timestamp(0) without time zone,
  needs_confirmation boolean default false,
  is_enabled boolean default false,
  created_by bigint not null,
  created_at timestamp(0) without time zone,
  updated_at timestamp(0) without time zone,
  deleted_at timestamp(0) without time zone
);
ALTER TABLE public.general_notifications OWNER TO viep_dba;

ALTER SEQUENCE public.general_notifications_id_seq OWNER TO viep_dba;

ALTER TABLE ONLY public.general_notifications
  ADD CONSTRAINT general_notifications_pkey PRIMARY KEY (id);

ALTER TABLE ONLY public.general_notifications
  ADD CONSTRAINT general_notifications_general_id_foreign FOREIGN KEY (created_by) REFERENCES public.users(id);

GRANT SELECT,INSERT,REFERENCES,DELETE,UPDATE ON TABLE public.general_notifications TO viep;

GRANT ALL ON SEQUENCE public.general_notifications_id_seq TO public;

CREATE TABLE general_notification_user
(
  general_notification_id bigint not null,
  user_id bigint not null
);

ALTER TABLE general_notification_user OWNER TO viep_dba;

ALTER TABLE ONLY public.general_notification_user
  ADD CONSTRAINT general_notification_user_general_notification_id_foreign FOREIGN KEY (general_notification_id) REFERENCES public.general_notifications(id);

ALTER TABLE ONLY public.general_notification_user
  ADD CONSTRAINT general_notification_user_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);

GRANT SELECT,INSERT,REFERENCES,DELETE,UPDATE ON TABLE public.general_notification_user TO viep;
-- Datum : 12-01-2023
-- Wie : Joshua
-- Waarom : Changed the 'response_data' status to 'field_checks'

-- --------------------------------------------------------------------

alter table screening
    rename column response_data to field_checks;

alter table screening
    add todo_checks json;

-- Wie : Mario Nujic
-- Waarom : Added Uuid to general notifications for sync > H4
-- Datum : 20-01-2023
ALTER TABLE general_notifications add column uuid UUID;
create table histories
(
  id              serial
    primary key,
  user_id         bigint       not null
    constraint histories_user_id_foreign
      references users,
  historable_type text,
  historable_id   bigint,
  remark          text,
  action          varchar(255) not null,
  created_at      timestamp(0),
  updated_at      timestamp(0)
);

alter table histories owner to viep_dba;

grant all on histories to viep;
grant all on sequence histories_id_seq to viep;

-- Datum : 25-01-2023
-- Wie : Mario
-- Waarom : Polymorphic history table

drop table screening_history;
-- Wie : Joshua Thijssen
-- Waarom : Nullable user id
-- Datum : 06-03-2023

alter table public.histories
    alter column user_id drop not null;
-- Datum  : 22-03-2023
-- Waarom : Multilingual general notifications
-- Wie    : Mario

-- Modify title column to json column
ALTER TABLE general_notifications
ALTER COLUMN title TYPE JSON USING to_json(title),
	ALTER COLUMN title SET NOT NULL,
	ALTER COLUMN title DROP DEFAULT;

-- Modify description column to json column
ALTER TABLE general_notifications
ALTER COLUMN description TYPE JSON USING to_json(description),
	ALTER COLUMN description DROP NOT NULL,
	ALTER COLUMN description DROP DEFAULT;

-- Update all rows to correct json format
UPDATE general_notifications
SET title = CONCAT('{"nl":' , title, '}')::json,
        description = CONCAT('{"nl":' , description, '}')::json;
-- Datum  : 13-04-2023
-- Waarom : Adding organisation to user
-- Wie    : Joshua Thijssen

alter table public.brba_users add org_name varchar(255);
-- Datum  : 24-04-2023
-- Waarom : Remove BSN from screening data
-- Wie    : Rick Lambrechts

UPDATE screening 
SET request_data = request_data::jsonb - 'bsn';
-- Datum : 18-01-2024
-- Waarom : Recreate screening_status_check with rescreen constrain
-- Wie   : Steve Pronk

ALTER TABLE screening
    drop constraint screening_status_check,
    add constraint screening_status_check
        check ((status)::text = ANY
            (ARRAY [('new'::character varying)::text, ('first'::character varying)::text, ('second'::character varying)::text, ('approved'::character varying)::text, ('rejected'::character varying)::text, ('rescreen'::character varying)::text]));
