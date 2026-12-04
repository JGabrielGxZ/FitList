create database fitlist;

use fitlist;

create table usuario(
nome varchar (45) not null,
email varchar (100) not null,
senha varchar (255) not null,
id int primary key auto_increment
);