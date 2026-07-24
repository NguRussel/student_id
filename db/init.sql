-- init.sql
-- Consolidated schema for the Student ID Card system.
-- Replaces the previous students.sql / signup_students.sql / sign_up.sql /
-- students_info.sql files, which had duplicate and conflicting definitions
-- of the same two tables (and one had a SQL syntax error). This is the
-- single source of truth, auto-run by MySQL on first container start.

CREATE DATABASE IF NOT EXISTS id;
USE id;

-- Registered users
CREATE TABLE IF NOT EXISTS signup (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    matricule VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    sex VARCHAR(10) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    level VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Least-privilege account for the Prometheus mysqld-exporter (monitoring
-- only needs to read server status, never application data).
CREATE USER IF NOT EXISTS 'exporter'@'%' IDENTIFIED BY 'exporterpassword';
GRANT PROCESS, REPLICATION CLIENT ON *.* TO 'exporter'@'%';
FLUSH PRIVILEGES;

-- Generated ID card records / history
CREATE TABLE IF NOT EXISTS students_info (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255),
    name VARCHAR(255),
    matricule VARCHAR(255),
    level INT,
    sex VARCHAR(20),
    department VARCHAR(255),
    photo_path LONGBLOB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
