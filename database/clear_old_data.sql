-- =====================================================================
-- clear_old_data.sql
-- Clears demo/old transactional data before handing the system to the
-- client. KEEPS all login/user data and all catalog/setup data.
--
-- KEPT:    roles, users, customers, login_attempts,
--          tent_types, tent_type_images, tents,
--          safari_packages, safari_package_images, vehicles,
--          meal_plans, meal_plan_images,
--          promotions, seasonal_pricing, system_settings
--
-- CLEARED: bookings, booking_guests, guests, booking_meals,
--          safaris, safari_assignments, payments, payment_evidence,
--          invoices, invoice_sequences, notifications, email_logs
--
-- Usage:   mysql -u root yala_safari < clear_old_data.sql
-- =====================================================================

USE `yala_safari`;

SET FOREIGN_KEY_CHECKS = 0;

-- Child tables first (order matters only as a safety net)
DELETE FROM `booking_guests`;
DELETE FROM `booking_meals`;
DELETE FROM `safari_assignments`;
DELETE FROM `safaris`;
DELETE FROM `payment_evidence`;
DELETE FROM `payments`;
DELETE FROM `invoices`;
DELETE FROM `invoice_sequences`;
DELETE FROM `notifications`;
DELETE FROM `email_logs`;
DELETE FROM `guests`;
DELETE FROM `bookings`;

-- Reset auto-increment counters so the client starts from ID 1
ALTER TABLE `bookings`            AUTO_INCREMENT = 1;
ALTER TABLE `guests`              AUTO_INCREMENT = 1;
ALTER TABLE `safaris`             AUTO_INCREMENT = 1;
ALTER TABLE `payments`            AUTO_INCREMENT = 1;
ALTER TABLE `invoices`            AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- Verification
-- =====================================================================
SELECT 'users (KEPT)'            AS tbl, COUNT(*) AS rows_left FROM `users`
UNION ALL SELECT 'roles (KEPT)',                COUNT(*) FROM `roles`
UNION ALL SELECT 'customers (KEPT)',            COUNT(*) FROM `customers`
UNION ALL SELECT 'tent_types (KEPT)',           COUNT(*) FROM `tent_types`
UNION ALL SELECT 'tents (KEPT)',                COUNT(*) FROM `tents`
UNION ALL SELECT 'safari_packages (KEPT)',      COUNT(*) FROM `safari_packages`
UNION ALL SELECT 'meal_plans (KEPT)',           COUNT(*) FROM `meal_plans`
UNION ALL SELECT 'vehicles (KEPT)',             COUNT(*) FROM `vehicles`
UNION ALL SELECT 'bookings (CLEARED)',          COUNT(*) FROM `bookings`
UNION ALL SELECT 'guests (CLEARED)',            COUNT(*) FROM `guests`
UNION ALL SELECT 'safaris (CLEARED)',           COUNT(*) FROM `safaris`
UNION ALL SELECT 'payments (CLEARED)',          COUNT(*) FROM `payments`
UNION ALL SELECT 'invoices (CLEARED)',          COUNT(*) FROM `invoices`
UNION ALL SELECT 'notifications (CLEARED)',     COUNT(*) FROM `notifications`
UNION ALL SELECT 'email_logs (CLEARED)',        COUNT(*) FROM `email_logs`;
