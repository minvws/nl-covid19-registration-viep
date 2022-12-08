create sequence users_id_seq;
alter sequence users_id_seq owner to postgres;


create table users
(
    id                        bigint  default nextval('users_id_seq'::regclass)                                          not null
        constraint users_pkey
            primary key,
    name                      varchar(255)                                                                               not null,
    email                     varchar(255)                                                                               not null
        constraint users_email_unique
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
    owner to postgres;


alter sequence users_id_seq owned by users.id;
