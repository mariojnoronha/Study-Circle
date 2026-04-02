-- StudyCircle v2 — Database Setup
-- Run this entire file in phpMyAdmin > SQL tab

CREATE DATABASE IF NOT EXISTS studycircle_v2;
USE studycircle_v2;

-- Users
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) UNIQUE NOT NULL,
    password   VARCHAR(255) NOT NULL,
    bio        VARCHAR(500) DEFAULT '',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- User subjects (many-to-many, min 3 enforced in PHP)
CREATE TABLE IF NOT EXISTS user_subjects (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    subject    VARCHAR(150) NOT NULL,
    UNIQUE KEY unique_user_subject (user_id, subject),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Study groups (max 4 subjects, max 35 members — enforced in PHP)
CREATE TABLE IF NOT EXISTS study_groups (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    description VARCHAR(500) DEFAULT '',
    creator_id  INT NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (creator_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Group subjects (max 4 per group — enforced in PHP)
CREATE TABLE IF NOT EXISTS group_subjects (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT NOT NULL,
    subject  VARCHAR(150) NOT NULL,
    UNIQUE KEY unique_group_subject (group_id, subject),
    FOREIGN KEY (group_id) REFERENCES study_groups(id) ON DELETE CASCADE
);

-- Group members (max 35 — enforced in PHP)
CREATE TABLE IF NOT EXISTS group_members (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    group_id  INT NOT NULL,
    user_id   INT NOT NULL,
    joined_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_member (group_id, user_id),
    FOREIGN KEY (group_id) REFERENCES study_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)  REFERENCES users(id)         ON DELETE CASCADE
);

-- Group messages
CREATE TABLE IF NOT EXISTS messages (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT NOT NULL,
    user_id  INT NOT NULL,
    message  TEXT NOT NULL,
    sent_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (group_id) REFERENCES study_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)  REFERENCES users(id)         ON DELETE CASCADE
);
