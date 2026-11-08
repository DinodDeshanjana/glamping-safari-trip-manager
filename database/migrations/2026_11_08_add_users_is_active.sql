-- Migration: soft-delete support for user accounts
-- Date: 2026-11-08
--
-- Existing installations only: fresh installs already get this column from
-- database/schema.sql / database/yala_safari_FULL_IMPORT.sql.
--
-- Deactivated accounts keep all bookings, payments and invoices for reporting
-- and audit purposes, but can no longer sign in.

ALTER TABLE `users`
    ADD COLUMN `is_active` TINYINT(1) NOT NULL DEFAULT 1 AFTER `role_id`,
    ADD KEY `idx_users_active` (`is_active`);
