-- ---------------------------------------------------------------------
-- Migration: bookings.cancellation_reason
-- Allows the admin to record why a booking was cancelled.
-- ---------------------------------------------------------------------

ALTER TABLE `bookings`
    ADD COLUMN `cancellation_reason` TEXT NULL AFTER `status`;