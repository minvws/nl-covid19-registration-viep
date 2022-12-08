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
    owner to postgres;

