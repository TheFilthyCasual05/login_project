-- setup.sql - creates the user_auth database, users table and test user.
-- Run in phpMyAdmin (Import tab, or paste into the SQL tab).
-- Test login: username Sean / password password
CREATE DATABASE IF NOT EXISTS user_auth;
USE user_auth;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Hash of "password" made with PHP-compatible bcrypt (same as password_hash()).
INSERT INTO users (username, password_hash)
VALUES ('Sean', '$2y$10$EEouvR5Gke2A8D1cQKF44eOrAbz7rvnXWxfdRaxkfOXQonkoHRpwO');
