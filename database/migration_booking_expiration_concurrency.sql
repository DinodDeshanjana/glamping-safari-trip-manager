-- =====================================================================
-- Migration: Add expires_at column and index to bookings
-- Purpose: Support temporary reservation TTL (20 minutes) for pre_booking
-- =====================================================================

ALTER TABLE `bookings`
    ADD COLUMN `expires_at` DATETIME NULL DEFAULT NULL AFTER `status`,
    ADD KEY `idx_bookings_status_expires` (`status`, `expires_at`);
