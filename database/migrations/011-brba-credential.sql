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

alter table brba_credentials
    owner to postgres;

