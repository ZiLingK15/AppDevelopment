-- Add date and time slot fields to borrow_requests table
ALTER TABLE borrow_requests 
ADD COLUMN IF NOT EXISTS borrow_date DATE NULL,
ADD COLUMN IF NOT EXISTS borrow_time_slot VARCHAR(20) NULL,
ADD COLUMN IF NOT EXISTS return_date DATE NULL,
ADD COLUMN IF NOT EXISTS return_time_slot VARCHAR(20) NULL;

