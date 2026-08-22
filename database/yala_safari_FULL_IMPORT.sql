-- =====================================================================
-- FULL IMPORT FILE - USE THIS ONE ONLY
-- Web-Based Glamping and Wildlife Safari Trip Management System
-- Sri Lanka Yala Safari
-- This file = schema.sql + all 6 migrations merged (complete DB)
-- Import this single file in phpMyAdmin or MySQL. No need to import the 6 migration files.
-- =====================================================================
-- How to import:
--   phpMyAdmin -> Select database yala_safari -> Import -> Choose this file -> Go
--   OR command line: mysql -u root -p < yala_safari_FULL_IMPORT.sql
-- Contains: roles, users, customers, guests, tent_types, tents, tent_type_images,
--           safari_time_slots, safari_packages, safari_package_images, guides,
--           vehicles, safari_assignments, safaris, meal_times, meal_plans,
--           booking_meals, bookings (with cancellation_reason), booking_guests,
--           payments, payment_evidence, invoices, promotions, seasonal_pricing,
--           system_settings, notifications, email_logs + seed data
-- =====================================================================

-- =====================================================================
-- Web-Based Glamping and Wildlife Safari Trip Management System
-- Sri Lanka Yala Safari
-- MySQL 8+ | InnoDB | utf8mb4
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `yala_safari`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `yala_safari`;

-- ---------------------------------------------------------------------
-- 1. roles
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `role_name` VARCHAR(50) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_roles_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. users
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role_id` INT UNSIGNED NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role` (`role_id`),
    CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. customers (optional profile extension for users with role Customer)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `nationality` VARCHAR(50) NULL,
    `passport_number` VARCHAR(50) NULL,
    `address` TEXT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_customers_user` (`user_id`),
    CONSTRAINT `fk_customers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. guests
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `guests`;
CREATE TABLE `guests` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `full_name` VARCHAR(100) NOT NULL,
    `document_type` ENUM('NIC','Passport','Driving License','Other') NOT NULL DEFAULT 'Passport',
    `document_number` VARCHAR(50) NULL,
    `nationality` VARCHAR(50) NULL,
    `date_of_birth` DATE NULL,
    `dietary_notes` TEXT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. tent_types
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `tent_types`;
CREATE TABLE `tent_types` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `capacity` INT NOT NULL DEFAULT 2,
    `has_ac` TINYINT(1) NOT NULL DEFAULT 0,
    `has_private_bath` TINYINT(1) NOT NULL DEFAULT 1,
    `has_private_pool` TINYINT(1) NOT NULL DEFAULT 0,
    `base_price_per_night` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `description` TEXT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. tents (physical tents)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `tents`;
CREATE TABLE `tents` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tent_type_id` INT UNSIGNED NOT NULL,
    `tent_number` VARCHAR(20) NOT NULL,
    `status` ENUM('available','maintenance','occupied') NOT NULL DEFAULT 'available',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_tents_number` (`tent_number`),
    KEY `idx_tents_type` (`tent_type_id`),
    CONSTRAINT `fk_tents_type` FOREIGN KEY (`tent_type_id`) REFERENCES `tent_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6b. tent_type_images (gallery images per tent type)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `tent_type_images`;
CREATE TABLE `tent_type_images` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tent_type_id` INT UNSIGNED NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_tti_type` (`tent_type_id`),
    CONSTRAINT `fk_tti_type` FOREIGN KEY (`tent_type_id`) REFERENCES `tent_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. safari_packages
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `safari_packages`;
CREATE TABLE `safari_packages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `duration` VARCHAR(50) NULL,
    `base_price_per_person` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `description` TEXT NULL,
    `time_slot_id` INT UNSIGNED NULL,
    PRIMARY KEY (`id`),
    KEY `idx_safari_packages_slot` (`time_slot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7b. safari_package_images (gallery images per safari package)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `safari_package_images`;
CREATE TABLE `safari_package_images` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `safari_package_id` INT UNSIGNED NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_spi_package` (`safari_package_id`),
    CONSTRAINT `fk_spi_package` FOREIGN KEY (`safari_package_id`) REFERENCES `safari_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. safari_time_slots
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `safari_time_slots`;
CREATE TABLE `safari_time_slots` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slot_name` ENUM('Morning','Evening','Full Day','Night') NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_slots_name` (`slot_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `safari_packages`
    ADD CONSTRAINT `fk_safari_packages_slot`
        FOREIGN KEY (`time_slot_id`) REFERENCES `safari_time_slots` (`id`) ON DELETE SET NULL;

-- ---------------------------------------------------------------------
-- 9. safaris (booked safari sessions; FK to bookings created below)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `safaris`;
CREATE TABLE `safaris` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` INT UNSIGNED NOT NULL,
    `safari_package_id` INT UNSIGNED NOT NULL,
    `time_slot_id` INT UNSIGNED NOT NULL,
    `safari_date` DATE NOT NULL,
    `guest_count` INT NOT NULL,
    `status` ENUM('scheduled','assigned','ready','in_progress','completed','cancelled') NOT NULL DEFAULT 'scheduled',
    PRIMARY KEY (`id`),
    KEY `idx_safaris_booking` (`booking_id`),
    KEY `idx_safaris_date_slot` (`safari_date`, `time_slot_id`),
    CONSTRAINT `fk_safaris_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_safaris_package` FOREIGN KEY (`safari_package_id`) REFERENCES `safari_packages` (`id`),
    CONSTRAINT `fk_safaris_slot` FOREIGN KEY (`time_slot_id`) REFERENCES `safari_time_slots` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10. guides
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `guides`;
CREATE TABLE `guides` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `skill` VARCHAR(100) NULL,
    `phone` VARCHAR(20) NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11. vehicles
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `vehicles`;
CREATE TABLE `vehicles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    `capacity` INT NOT NULL DEFAULT 4,
    `type` VARCHAR(50) NOT NULL DEFAULT 'Jeep',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 12. safari_assignments
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `safari_assignments`;
CREATE TABLE `safari_assignments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `safari_id` INT UNSIGNED NOT NULL,
    `guide_id` INT UNSIGNED NULL,
    `vehicle_id` INT UNSIGNED NULL,
    `status` ENUM('pending','assigned') NOT NULL DEFAULT 'pending',
    `assigned_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_assignment_safari` (`safari_id`),
    KEY `idx_assignments_guide` (`guide_id`),
    KEY `idx_assignments_vehicle` (`vehicle_id`),
    CONSTRAINT `fk_assignments_safari` FOREIGN KEY (`safari_id`) REFERENCES `safaris` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_assignments_guide` FOREIGN KEY (`guide_id`) REFERENCES `guides` (`id`),
    CONSTRAINT `fk_assignments_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 13. meal_times
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `meal_times`;
CREATE TABLE `meal_times` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `meal_name` ENUM('Breakfast','Lunch','Dinner') NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_meal_times_name` (`meal_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 14. meal_plans
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `meal_plans`;
CREATE TABLE `meal_plans` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `plan_type` ENUM('recurring','one_time') NOT NULL DEFAULT 'recurring',
    `base_price_per_person` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `description` TEXT NULL,
    `meal_time_id` INT UNSIGNED NULL,
    PRIMARY KEY (`id`),
    KEY `idx_meal_plans_time` (`meal_time_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `meal_plans`
    ADD CONSTRAINT `fk_meal_plans_time`
        FOREIGN KEY (`meal_time_id`) REFERENCES `meal_times` (`id`) ON DELETE SET NULL;

-- ---------------------------------------------------------------------
-- 15. booking_meals (per-booking meal plan line items)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `booking_meals`;
CREATE TABLE `booking_meals` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` INT UNSIGNED NOT NULL,
    `meal_plan_id` INT UNSIGNED NOT NULL,
    `meal_date` DATE NULL,
    `guest_count` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_booking_meals_booking` (`booking_id`),
    KEY `idx_booking_meals_plan` (`meal_plan_id`),
    CONSTRAINT `fk_booking_meals_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_booking_meals_plan` FOREIGN KEY (`meal_plan_id`) REFERENCES `meal_plans` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 16. bookings
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_reference` VARCHAR(20) NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `tent_id` INT UNSIGNED NOT NULL,
    `check_in` DATE NOT NULL,
    `check_out` DATE NOT NULL,
    `number_of_guests` INT NOT NULL,
    `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `deposit_amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `balance_amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `promo_code` VARCHAR(20) NULL,
    `discount_amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `status` ENUM('pre_booking','payment_pending','payment_slip_uploaded','payment_verified','confirmed','checked_in','checked_out','completed','cancelled') NOT NULL DEFAULT 'pre_booking',
    `cancellation_reason` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_bookings_reference` (`booking_reference`),
    KEY `idx_bookings_user` (`user_id`),
    KEY `idx_bookings_tent` (`tent_id`),
    KEY `idx_bookings_dates_status` (`check_in`, `check_out`, `status`),
    CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
    CONSTRAINT `fk_bookings_tent` FOREIGN KEY (`tent_id`) REFERENCES `tents` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 17. booking_guests
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `booking_guests`;
CREATE TABLE `booking_guests` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` INT UNSIGNED NOT NULL,
    `guest_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_booking_guests_booking` (`booking_id`),
    KEY `idx_booking_guests_guest` (`guest_id`),
    CONSTRAINT `fk_booking_guests_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_booking_guests_guest` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 18. payments
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` INT UNSIGNED NOT NULL,
    `payment_type` ENUM('deposit','balance','refund') NOT NULL DEFAULT 'deposit',
    `amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `payment_method` ENUM('bank_transfer','cash','card') NOT NULL DEFAULT 'bank_transfer',
    `payment_date` DATE NULL,
    `status` ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
    PRIMARY KEY (`id`),
    KEY `idx_payments_booking` (`booking_id`),
    KEY `idx_payments_status` (`status`),
    CONSTRAINT `fk_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 19. payment_evidence
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `payment_evidence`;
CREATE TABLE `payment_evidence` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `payment_id` INT UNSIGNED NOT NULL,
    `file_path` VARCHAR(255) NULL,
    `uploaded_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `notes` TEXT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_evidence_payment` (`payment_id`),
    CONSTRAINT `fk_evidence_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 20. invoices
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `invoices`;
CREATE TABLE `invoices` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` INT UNSIGNED NOT NULL,
    `invoice_number` VARCHAR(20) NOT NULL,
    `invoice_date` DATE NOT NULL,
    `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `tax_amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `status` ENUM('draft','issued') NOT NULL DEFAULT 'draft',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_invoices_number` (`invoice_number`),
    KEY `idx_invoices_booking` (`booking_id`),
    CONSTRAINT `fk_invoices_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 21. promotions
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `promotions`;
CREATE TABLE `promotions` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(20) NOT NULL,
    `discount_type` ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
    `value` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `valid_from` DATE NOT NULL,
    `valid_to` DATE NOT NULL,
    `min_nights` INT NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_promotions_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 22. seasonal_pricing
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `seasonal_pricing`;
CREATE TABLE `seasonal_pricing` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `season_name` VARCHAR(50) NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `multiplier` DECIMAL(3,2) NOT NULL DEFAULT 1.00,
    PRIMARY KEY (`id`),
    KEY `idx_seasonal_dates` (`start_date`, `end_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 23. system_settings
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(50) NOT NULL,
    `setting_value` VARCHAR(255) NOT NULL DEFAULT '',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SEED DATA
-- =====================================================================

-- Roles
INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'Customer'),
(2, 'Front Office Officer'),
(3, 'Safari Manager'),
(4, 'Finance Officer'),
(5, 'System Administrator');

-- Users
-- Admin@123 | Demo@123 | Customer@123 (all generated with password_hash(), PASSWORD_BCRYPT)
INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password_hash`, `role_id`) VALUES
(1, 'System Administrator', 'admin@srilankayalasafari.lk', '0771111111', '$2y$10$afSjwTMXL1yrDGxRSP7WJe6fCm4LijQnwMIej5C9/W32ujjRI4cjG', 5),
(2, 'Front Office Officer', 'frontoffice@demo.lk', '0772222222', '$2y$10$upyEc2U2Yhv.qJGM7TJvwOE8hZQ6QjFFVKqFsqPXkuBx357h3sgEe', 2),
(3, 'Safari Manager', 'safarimanager@demo.lk', '0773333333', '$2y$10$upyEc2U2Yhv.qJGM7TJvwOE8hZQ6QjFFVKqFsqPXkuBx357h3sgEe', 3),
(4, 'Finance Officer', 'finance@demo.lk', '0774444444', '$2y$10$upyEc2U2Yhv.qJGM7TJvwOE8hZQ6QjFFVKqFsqPXkuBx357h3sgEe', 4),
(5, 'Demo Customer', 'customer@demo.lk', '0775555555', '$2y$10$Cmc8Fwl2A1wOlln8XwBVsOFClyi7b0.F7kQxEqSN9YqMOgNL1fqaW', 1);

-- Customer profile
INSERT INTO `customers` (`user_id`, `nationality`, `passport_number`, `address`) VALUES
(5, 'Sri Lankan', 'N12345678', 'No 12, Galle Road, Colombo, Sri Lanka');

-- Tent types (8)
INSERT INTO `tent_types` (`id`, `name`, `capacity`, `has_ac`, `has_private_bath`, `has_private_pool`, `base_price_per_night`, `description`) VALUES
(1, 'Standard Safari Tent', 2, 0, 1, 0, 22000.00, 'Classic canvas tent with private bath, no air conditioning.'),
(2, 'Deluxe Safari Tent',   2, 1, 1, 0, 30000.00, 'Air conditioned tent with private bath and veranda.'),
(3, 'Family Safari Tent',   4, 1, 1, 0, 42000.00, 'Spacious tent for families with air conditioning.'),
(4, 'Luxury Safari Tent',   2, 1, 1, 0, 50000.00, 'Premium tent with king bed, AC and private bath.'),
(5, 'Pool Suite Tent',      2, 1, 1, 1, 68000.00, 'Suite tent with private plunge pool.'),
(6, 'Lake Suite Tent',      4, 1, 1, 0, 55000.00, 'Lake view suite with AC and private bath.'),
(7, 'Honeymoon Safari Tent',2, 1, 1, 1, 75000.00, 'Romantic suite with private pool for honeymooners.'),
(8, 'Premium Family Tent',  6, 1, 1, 0, 65000.00, 'Largest family tent sleeping up to six guests.');

-- Tent type gallery images (defaults; replaceable from the admin panel)
INSERT INTO `tent_type_images` (`tent_type_id`, `image_path`, `sort_order`) VALUES
(1, '/assets/images/Tent/279124493.jpg', 0),
(2, '/assets/images/Tent/320214946.jpg', 0),
(3, '/assets/images/Tent/320214986.jpg', 0),
(4, '/assets/images/Tent/358510152.jpg', 0),
(5, '/assets/images/Tent/358510579.jpg', 0),
(6, '/assets/images/Tent/358513087.jpg', 0),
(7, '/assets/images/Tent/358513120.jpg', 0),
(8, '/assets/images/Tent/279124493.jpg', 0);

-- Physical tents (one per type)
INSERT INTO `tents` (`id`, `tent_type_id`, `tent_number`, `status`) VALUES
(1, 1, 'T001', 'available'),
(2, 2, 'T002', 'available'),
(3, 3, 'T003', 'available'),
(4, 4, 'T004', 'available'),
(5, 5, 'T005', 'available'),
(6, 6, 'T006', 'available'),
(7, 7, 'T007', 'available'),
(8, 8, 'T008', 'available');

-- Safari packages (12)
INSERT INTO `safari_packages` (`id`, `name`, `duration`, `base_price_per_person`, `description`, `time_slot_id`) VALUES
(1,  'Morning Safari',           '3 Hours',     5000.00,  'Early morning drive into Yala National Park.', 1),
(2,  'Evening Safari',           '3 Hours',     5000.00,  'Late afternoon drive, best for leopard sightings.', 2),
(3,  'Full Day Safari',          '12 Hours',    12000.00, 'Full day exploration with packed lunch.', 3),
(4,  'Leopard Tracking Safari',  '3 Hours',     8000.00,  'Specialised drive targeting leopard territories.', 2),
(5,  'Bird Watching Safari',     '3 Hours',     4500.00,  'Guided bird watching with expert naturalist.', 1),
(6,  'Elephant Watching Safari', '3 Hours',     5500.00,  'Focus on elephant herds and waterholes.', 2),
(7,  'Sloth Bear Safari',        '4 Hours',     6000.00,  'Dawn drive for sloth bear habitats.', 1),
(8,  'Wildlife Photography Safari', '4 Hours',  10000.00, 'Photography-focused drive with photographer guide.', 2),
(9,  'Night Nature Walk',        '2 Hours',     3000.00,  'Guided night walk on camp trails.', 4),
(10, 'Camping Experience',       '1 Night',     20000.00, 'Bush camping experience under the stars.', 4),
(11, 'Jeep Safari + Picnic Lunch', '5 Hours',   15000.00, 'Safari drive followed by lakeside picnic lunch.', 3),
(12, 'Family Wildlife Safari',   '3 Hours',     4000.00,  'Family friendly safari for children and parents.', 1);

-- Time slots (4)
INSERT INTO `safari_time_slots` (`id`, `slot_name`, `start_time`, `end_time`) VALUES
(1, 'Morning',  '06:00:00', '09:00:00'),
(2, 'Evening',  '15:00:00', '18:00:00'),
(3, 'Full Day', '06:00:00', '18:00:00'),
(4, 'Night',    '19:00:00', '21:00:00');

-- Safari package images (one per package, reuse shipped safari photos)
INSERT INTO `safari_package_images` (`safari_package_id`, `image_path`, `sort_order`) VALUES
(1,  '/assets/images/Tent/279124493.jpg', 0),
(2,  '/assets/images/Tent/320214946.jpg', 0),
(3,  '/assets/images/Tent/320214986.jpg', 0),
(4,  '/assets/images/Tent/358510152.jpg', 0),
(5,  '/assets/images/Tent/358510579.jpg', 0),
(6,  '/assets/images/Tent/358513087.jpg', 0),
(7,  '/assets/images/Tent/358513120.jpg', 0),
(8,  '/assets/images/Tent/279124493.jpg', 0),
(9,  '/assets/images/Tent/320214946.jpg', 0),
(10, '/assets/images/Tent/320214986.jpg', 0),
(11, '/assets/images/Tent/358510152.jpg', 0),
(12, '/assets/images/Tent/358510579.jpg', 0);

-- Guides (2)
INSERT INTO `guides` (`id`, `name`, `skill`, `phone`) VALUES
(1, 'Guide 1', 'General Wildlife Expert', '0711112222'),
(2, 'Guide 2 (Bird Expert)', 'Bird Watching Specialist', '0713334444');

-- Vehicles (2)
INSERT INTO `vehicles` (`id`, `name`, `capacity`, `type`) VALUES
(1, 'Jeep 1', 6, 'Jeep'),
(2, 'Jeep 2', 6, 'Jeep');

-- Meal times (3)
INSERT INTO `meal_times` (`id`, `meal_name`, `start_time`, `end_time`) VALUES
(1, 'Breakfast', '07:00:00', '09:00:00'),
(2, 'Lunch',     '12:00:00', '14:00:00'),
(3, 'Dinner',    '19:00:00', '21:00:00');

-- Meal plans (12)
INSERT INTO `meal_plans` (`id`, `name`, `plan_type`, `base_price_per_person`, `description`, `meal_time_id`) VALUES
(1,  'Breakfast Only',              'recurring', 2500.00,  'Daily breakfast at camp restaurant.', 1),
(2,  'Dinner Only',                 'recurring', 4000.00,  'Daily dinner at camp restaurant.', 3),
(3,  'Breakfast + Dinner',          'recurring', 6000.00,  'Daily breakfast and dinner.', NULL),
(4,  'Half Board',                  'recurring', 6500.00,  'Breakfast and dinner with water.', NULL),
(5,  'Full Board',                  'recurring', 9000.00,  'All three meals daily.', NULL),
(6,  'All Inclusive',               'recurring', 12000.00, 'All meals plus selected beverages.', NULL),
(7,  'Picnic Breakfast',            'one_time',  3500.00,  'Breakfast pack for morning safaris.', 1),
(8,  'BBQ Dinner Under the Stars',  'one_time',  7000.00,  'One night BBQ experience.', 3),
(9,  'Vegetarian Meal',             'recurring', 0.00,     'Dietary flag - use as guest dietary note, not a plan.', NULL),
(10, 'Vegan Meal',                  'recurring', 0.00,     'Dietary flag - use as guest dietary note, not a plan.', NULL),
(11, 'Kids Meal',                   'recurring', 0.00,     'Dietary flag - use as guest dietary note, not a plan.', NULL),
(12, 'Sri Lankan Traditional Buffet', 'one_time', 5000.00, 'Authentic Sri Lankan buffet dinner.', 3);

-- Sample bookings (for demonstration of every role workflow)
INSERT INTO `bookings` (`id`, `booking_reference`, `user_id`, `tent_id`, `check_in`, `check_out`,
                        `number_of_guests`, `total_amount`, `deposit_amount`, `balance_amount`,
                        `promo_code`, `discount_amount`, `status`) VALUES
-- Booking 1: pending deposit slip for Finance Officer + Safari Manager demo
(1, 'BK2026082001', 5, 1, '2026-08-20', '2026-08-22', 2,
 86100.00, 25830.00, 60270.00, NULL, 0.00, 'payment_slip_uploaded'),
-- Booking 2: confirmed, checking in today, for Front Office demo
(2, 'BK2026081602', 5, 3, '2026-08-16', '2026-08-18', 4,
 119600.00, 35880.00, 83720.00, NULL, 0.00, 'confirmed');

-- Guests
INSERT INTO `guests` (`id`, `full_name`, `document_type`, `document_number`, `nationality`, `date_of_birth`, `dietary_notes`) VALUES
(1, 'John Silva',   'Passport', 'P1234567', 'United Kingdom', '1990-05-12', 'Vegetarian'),
(2, 'Jane Silva',   'Passport', 'P7654321', 'United Kingdom', '1992-08-24', NULL),
(3, 'Ayesha Perera', 'NIC',     '198812345678', 'Sri Lankan',  '1988-03-10', NULL),
(4, 'Kasun Perera',  'NIC',     '198612345678', 'Sri Lankan',  '1986-11-02', NULL);

-- Booking guests
INSERT INTO `booking_guests` (`booking_id`, `guest_id`) VALUES
(1, 1),
(1, 2),
(2, 3),
(2, 4);

-- Safaris
INSERT INTO `safaris` (`id`, `booking_id`, `safari_package_id`, `time_slot_id`, `safari_date`, `guest_count`, `status`) VALUES
(1, 1, 1, 1, '2026-08-21', 2, 'scheduled'),  -- Morning Safari for booking 1
(2, 2, 2, 2, '2026-08-17', 4, 'scheduled');  -- Evening Safari for booking 2

-- Booking meals
INSERT INTO `booking_meals` (`booking_id`, `meal_plan_id`, `meal_date`, `guest_count`) VALUES
(1, 3, NULL, 2);  -- Breakfast + Dinner (recurring) for booking 1

-- Payments
INSERT INTO `payments` (`id`, `booking_id`, `payment_type`, `amount`, `payment_method`, `payment_date`, `status`) VALUES
(1, 1, 'deposit', 25830.00, 'bank_transfer', '2026-08-10', 'pending'),   -- waiting for Finance Officer
(2, 2, 'deposit', 35880.00, 'bank_transfer', '2026-08-14', 'verified');  -- already verified

-- Payment evidence
INSERT INTO `payment_evidence` (`payment_id`, `file_path`, `notes`) VALUES
(1, NULL, 'Slip screenshot pending upload review'),
(2, NULL, 'Verified via bank statement');

-- Promotions
INSERT INTO `promotions` (`id`, `code`, `discount_type`, `value`, `valid_from`, `valid_to`, `min_nights`) VALUES
(1, 'WILD10', 'percent', 10.00, '2026-01-01', '2027-12-31', 2);

-- Seasonal pricing
INSERT INTO `seasonal_pricing` (`id`, `season_name`, `start_date`, `end_date`, `multiplier`) VALUES
(1, 'Low Season',  '2026-05-01', '2026-07-14', 0.90),
(2, 'High Season', '2026-07-15', '2026-08-31', 1.15),
(3, 'Low Season',  '2026-09-01', '2026-12-14', 0.90),
(4, 'Peak Season', '2026-12-15', '2027-01-10', 1.35),
(5, 'High Season', '2027-01-11', '2027-04-30', 1.15);

-- System settings
INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES
('deposit_percentage', '30'),
('tax_rate', '0'),
('extra_guest_fee', '5000'),
('currency', 'LKR');


-- ---------------------------------------------------------------------
-- 24. notifications (in-app notifications)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `type` VARCHAR(50) NOT NULL,
    `message` VARCHAR(255) NOT NULL,
    `booking_id` INT UNSIGNED NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_notifications_user_read` (`user_id`, `is_read`),
    CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 25. email_logs (transactional email audit)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `email_logs`;
CREATE TABLE `email_logs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` INT UNSIGNED NULL,
    `recipient_email` VARCHAR(150) NOT NULL,
    `email_type` VARCHAR(50) NOT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `status` ENUM('sent','failed') NOT NULL DEFAULT 'sent',
    `error_message` TEXT NULL,
    `sent_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_email_logs_booking_type` (`booking_id`, `email_type`),
    KEY `idx_email_logs_status` (`status`),
    CONSTRAINT `fk_email_logs_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
