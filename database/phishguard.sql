-- PhishGuard Database Schema

CREATE DATABASE IF NOT EXISTS phishguard;
USE phishguard;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- URL scans table
CREATE TABLE IF NOT EXISTS url_scans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    url TEXT NOT NULL,
    risk_score INT NOT NULL,
    risk_level ENUM('Low', 'Medium', 'High') NOT NULL,
    analysis_details TEXT,
    threat_type VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Email scans table (column is 'content', NOT 'email_content')
CREATE TABLE IF NOT EXISTS email_scans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    risk_score INT NOT NULL,
    risk_level ENUM('Low', 'Medium', 'High') NOT NULL,
    analysis_details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Quiz results table
CREATE TABLE IF NOT EXISTS quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    score INT NOT NULL,
    total INT NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- System logs table
CREATE TABLE IF NOT EXISTS system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    detail TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================================
-- MIGRATION: If your database already exists with the OLD column name
-- 'email_content', this renames it to 'content' without losing data.
-- Safe to run even if already correct — it checks first.
-- =====================================================================
DROP PROCEDURE IF EXISTS fix_email_scans_column;
DELIMITER //
CREATE PROCEDURE fix_email_scans_column()
BEGIN
    IF EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'email_scans'
          AND COLUMN_NAME = 'email_content'
    ) THEN
        ALTER TABLE email_scans CHANGE email_content content TEXT NOT NULL;
    END IF;
END //
DELIMITER ;
CALL fix_email_scans_column();
DROP PROCEDURE IF EXISTS fix_email_scans_column;

-- Insert sample data (passwords are 'Admin@123' and 'Demo@123')
INSERT IGNORE INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@phishguard.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Demo User', 'demo@phishguard.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');
