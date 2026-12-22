CREATE DATABASE hub;
CREATE DATABASE hub_test;
CREATE DATABASE contentauthor;

\connect hub
CREATE SCHEMA IF NOT EXISTS hub;

\connect contentauthor
CREATE SCHEMA IF NOT EXISTS contentauthor;
