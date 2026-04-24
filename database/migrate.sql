-- PhishGuard Migration Script
-- Run this in phpMyAdmin if you already have data in email_scans
-- and are getting "Unknown column 'email_content'" errors.

USE phishguard;

-- Check if old column exists and rename it
SET @col_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'phishguard' 
    AND TABLE_NAME = 'email_scans' 
    AND COLUMN_NAME = 'email_content'
);

-- Run this line manually if @col_exists = 1:
-- ALTER TABLE email_scans CHANGE email_content content TEXT NOT NULL;

-- OR: If you have no important data, just drop and recreate:
-- DROP TABLE IF EXISTS email_scans;
-- CREATE TABLE email_scans (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     user_id INT NOT NULL,
--     content TEXT NOT NULL,
--     risk_score INT NOT NULL,
--     risk_level ENUM('Low', 'Medium', 'High') NOT NULL,
--     analysis_details TEXT,
--     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--     FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
-- );
