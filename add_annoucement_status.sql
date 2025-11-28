-- Add status column to announcements table for publishing control
ALTER TABLE announcements 
ADD COLUMN status ENUM('Draft', 'Published') DEFAULT 'Draft' AFTER updated_at;

