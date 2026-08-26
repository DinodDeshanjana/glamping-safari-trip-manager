-- Migration: Add vehicle driver details and license plate to vehicles table
-- Web-Based Glamping and Wildlife Safari Trip Management System

ALTER TABLE `vehicles`
    ADD COLUMN `license_plate` VARCHAR(30) NULL AFTER `type`,
    ADD COLUMN `driver_name` VARCHAR(100) NULL AFTER `license_plate`,
    ADD COLUMN `driver_phone` VARCHAR(30) NULL AFTER `driver_name`;

-- Update existing sample vehicles with realistic driver and plate info
UPDATE `vehicles`
SET `license_plate` = 'WP-CAB-8842',
    `driver_name` = 'Kamal Silva',
    `driver_phone` = '+94 77 123 4567'
WHERE `id` = 1;

UPDATE `vehicles`
SET `license_plate` = 'WP-CAA-4419',
    `driver_name` = 'Sunil Perera',
    `driver_phone` = '+94 71 987 6543'
WHERE `id` = 2;
