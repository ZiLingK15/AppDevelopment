-- Add package_bookings table for convocation photo package reservations
CREATE TABLE IF NOT EXISTS package_bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  package_type ENUM('A', 'B', 'C', 'D') NOT NULL,
  booking_date DATE NOT NULL,
  time_slot VARCHAR(20) NOT NULL,
  number_of_people INT DEFAULT 1,
  contact_phone VARCHAR(30),
  special_requests TEXT,
  status ENUM('Pending', 'Confirmed', 'Cancelled', 'Completed') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_user_date (user_id, booking_date),
  INDEX idx_status (status)
);

