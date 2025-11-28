-- Seed sample equipment data (matching admin page display)
-- This will populate the equipment table with sample data for testing

INSERT INTO equipment (name, type, qty, condition_label, status, description, remark) VALUES
('Canon EOS R5', 'Camera', 3, 'Excellent', 'Available', 'Professional mirrorless camera with 45MP sensor', 'Ready for immediate use'),
('Sony A7 IV', 'Camera', 2, 'Good', 'Available', 'Full-frame mirrorless camera with 33MP sensor', 'All units currently borrowed'),
('Canon RF 24-70mm f/2.8', 'Lens', 4, 'Excellent', 'Available', 'Professional zoom lens for Canon RF mount', 'High quality lens'),
('Godox SL-60W', 'Lighting', 5, 'Good', 'Available', 'LED video light with 60W output', 'Good condition'),
('Manfrotto 055 Tripod', 'Accessories', 6, 'Fair', 'Available', 'Professional tripod with adjustable height', 'Some wear but functional'),
('DJ Ronin-S', 'Stabilizer', 1, 'Excellent', 'Maintenance', '3-axis gimbal stabilizer for cameras', 'Currently under maintenance');

