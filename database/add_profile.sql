-- Add profile fields to users table
-- Safe to run multiple times
ALTER TABLE users 
  ADD COLUMN IF NOT EXISTS display_name VARCHAR(100) NULL AFTER name,
  ADD COLUMN IF NOT EXISTS profile_picture VARCHAR(255) NULL AFTER display_name;
