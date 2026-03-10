-- FILE: db.sql
CREATE DATABASE IF NOT EXISTS shepherd_demo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shepherd_demo;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    tour_completed TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, tour_completed)
VALUES ('demo_user', 0)
ON DUPLICATE KEY UPDATE username = VALUES(username);