-- Add email_verifications table for registration verification codes
CREATE TABLE IF NOT EXISTS email_verifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL,
  verification_code VARCHAR(4) NOT NULL,
  expires_at DATETIME NOT NULL,
  verified_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email_code (email, verification_code),
  INDEX idx_expires (expires_at)
);

-- Add email_verified column to users table (optional, for tracking verification status)
-- Note: If column already exists, this will produce an error which can be safely ignored
ALTER TABLE users ADD COLUMN email_verified BOOLEAN DEFAULT FALSE;

