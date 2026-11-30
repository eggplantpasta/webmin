create table if not exists users (
    user_id integer primary key,
    username text not null unique collate nocase,
    password text not null,
    session_version integer not null default 1,
    must_change_password integer not null default 0,
    email text not null unique collate nocase,
    admin integer not null default 0,
    approved_at datetime default null,
    disabled_at datetime default null,
    created_at datetime not null default current_timestamp
);
