CREATE DATABASE IF NOT EXISTS qa_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qa_manager;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Admin', 'QA User') NOT NULL DEFAULT 'QA User',
    created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    description TEXT NULL,
    created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS test_cases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    test_case_code VARCHAR(60) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    preconditions TEXT NULL,
    steps TEXT NULL,
    expected_result TEXT NULL,
    actual_result TEXT NULL,
    status ENUM('New', 'Testing', 'Pass', 'Fail') NOT NULL DEFAULT 'New',
    priority ENUM('High', 'Medium', 'Low') NOT NULL DEFAULT 'Medium',
    project_id INT NOT NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_test_case_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS bugs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bug_code VARCHAR(60) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    steps_to_reproduce TEXT NULL,
    expected_result TEXT NULL,
    actual_result TEXT NULL,
    severity ENUM('Critical', 'High', 'Medium', 'Low') NOT NULL DEFAULT 'Medium',
    status ENUM('Open', 'In Progress', 'Fixed', 'Retested', 'Closed') NOT NULL DEFAULT 'Open',
    project_id INT NOT NULL,
    test_case_id INT NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_bug_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    CONSTRAINT fk_bug_test_case FOREIGN KEY (test_case_id) REFERENCES test_cases(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS attachments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entity_type ENUM('test_case', 'bug') NOT NULL,
    entity_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL
);

INSERT INTO users(name, email, password_hash, role, created_at)
SELECT 'Admin', 'admin@local.test', '$2y$10$pjJotVDeD8AqvPly6w6HmuwRGA2f6zlJ/NM5YbMqyoVKBsEIZwYtS', 'Admin', NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='admin@local.test');

-- If you already created the database before this update, run:
-- ALTER TABLE test_cases MODIFY COLUMN status ENUM('New','Testing','Pass','Fail') NOT NULL DEFAULT 'New';
