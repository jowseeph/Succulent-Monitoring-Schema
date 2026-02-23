create database succulent_monitoring;

use succulent_monitoring;

create table user(
    -> user_id int auto_increment primary key,
    -> username varchar(50) unique,
    -> password varchar(20),
    -> role enum('admin','user'),
    -> created_at datetime default current_timestamp);

create table humidity (
    -> humidity_id int auto_increment primary key,
    -> humidity_percent decimal(5,2),
    -> status varchar(20),
    -> recorded_at datetime default current_timestamp);

    create table user_logs (
    -> log_id int auto_increment primary key,
    -> user_id int,
    -> humidity_id int,
    -> foreign key(user_id) references user(user_id),
    -> foreign key(humidity_id) references humidity(humidity_id));