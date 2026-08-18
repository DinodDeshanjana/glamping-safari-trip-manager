-- Migration: link meal plans to a fixed meal time (Breakfast / Lunch / Dinner).
-- Run this once against an existing database:
--   mysql -u root yala_safari < database/migration_meal_plan_meal_time.sql

CREATE TABLE IF NOT EXISTS `meal_times` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `meal_name` ENUM('Breakfast','Lunch','Dinner') NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_meal_times_name` (`meal_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `meal_times` (`id`, `meal_name`, `start_time`, `end_time`) VALUES
(1, 'Breakfast', '07:00:00', '09:00:00'),
(2, 'Lunch',     '12:00:00', '14:00:00'),
(3, 'Dinner',    '19:00:00', '21:00:00');

ALTER TABLE `meal_plans`
    ADD COLUMN `meal_time_id` INT UNSIGNED NULL AFTER `description`,
    ADD KEY `idx_meal_plans_time` (`meal_time_id`),
    ADD CONSTRAINT `fk_meal_plans_time`
        FOREIGN KEY (`meal_time_id`) REFERENCES `meal_times` (`id`) ON DELETE SET NULL;

-- Map seeded plans to their natural meal time (multi-meal / dietary flags stay NULL).
UPDATE `meal_plans` SET `meal_time_id` = 1 WHERE `name` IN ('Breakfast Only', 'Picnic Breakfast');
UPDATE `meal_plans` SET `meal_time_id` = 3 WHERE `name` IN ('Dinner Only', 'BBQ Dinner Under the Stars', 'Sri Lankan Traditional Buffet');