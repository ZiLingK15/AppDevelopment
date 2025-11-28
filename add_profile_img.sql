-- Add profile_img column to users table for storing profile picture paths
ALTER TABLE users 
ADD COLUMN profile_img VARCHAR(255) NULL AFTER phone;

