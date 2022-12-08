create sequence brba_users_id_seq;
alter sequence brba_users_id_seq owner to postgres;


create table brba_users
(
    id                        bigint  default nextval('brba_users_id_seq'::regclass)                                          not null
        constraint brba_users_pkey
            primary key,
    name                      varchar(255)                                                                               not null,
    email                     varchar(255)                                                                               not null
        constraint brba_users_email_unique
            unique,
    email_verified_at         timestamp(0),
    password_updated_at       timestamp(0),
    last_login_at             timestamp(0),
    password                  varchar(255)                                                                               not null,
    remember_token            varchar(100),
    created_at                timestamp(0),
    updated_at                timestamp(0),
    two_factor_secret         text,
    two_factor_recovery_codes text,
    active                    boolean default true                                                                       not null,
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
    screen_completed_at       timestamp(0),                     -- only set when the screening is completed, either successfull or not
    synced_to_frontend        boolean default false not null    -- true when the user has been synced to the frontend
);

alter table brba_users
    owner to postgres;


alter sequence brba_users_id_seq owned by brba_users.id;
