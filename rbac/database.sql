CREATE DATABASE IF NOT EXISTS latihan_session;
USE latihan_session;

CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,           -- hasil password_hash()
    role     ENUM('admin','editor','viewer') NOT NULL DEFAULT 'viewer'
);
