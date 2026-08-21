-- ---------------------------------------------------------------------
-- Migration: email_logs table
-- Tracks all outgoing emails, delivery status, and prevents duplicates.
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `email_logs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` INT UNSIGNED NULL,
    `recipient_email` VARCHAR(150) NOT NULL,
    `email_type` VARCHAR(50) NOT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `status` ENUM('sent', 'failed') NOT NULL DEFAULT 'sent',
    `error_message` TEXT NULL,
    `sent_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_email_logs_booking_type` (`booking_id`, `email_type`),
    KEY `idx_email_logs_status` (`status`),
    CONSTRAINT `fk_email_logs_booking`
        FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
