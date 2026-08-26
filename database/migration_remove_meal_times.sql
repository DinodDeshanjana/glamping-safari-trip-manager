-- Migration: Remove `meal_times` table and embed meal_type and serving times directly into `meal_plans`
-- Brand: Yala Glamping & Safari Resort
-- Date: 2026-08-26

-- 1. Add `meal_type`, `start_time`, and `end_time` columns to `meal_plans` if they don't already exist
ALTER TABLE `meal_plans`
    ADD COLUMN `meal_type` ENUM('Breakfast','Lunch','Dinner') NOT NULL DEFAULT 'Breakfast' AFTER `name`,
    ADD COLUMN `start_time` TIME NOT NULL DEFAULT '07:00:00' AFTER `meal_type`,
    ADD COLUMN `end_time` TIME NOT NULL DEFAULT '09:00:00' AFTER `start_time`;

-- 2. Migrate existing times from `meal_times` table if `meal_times` exists
UPDATE `meal_plans` mp
JOIN `meal_times` mt ON mt.id = mp.meal_time_id
SET mp.meal_type = mt.meal_name,
    mp.start_time = mt.start_time,
    mp.end_time = mt.end_time;

-- 3. Set accurate default service timings for existing specialized plans
UPDATE `meal_plans` SET `meal_type` = 'Breakfast', `start_time` = '07:00:00', `end_time` = '09:00:00' WHERE `name` = 'Breakfast Only';
UPDATE `meal_plans` SET `meal_type` = 'Dinner',    `start_time` = '19:00:00', `end_time` = '21:00:00' WHERE `name` = 'Dinner Only';
UPDATE `meal_plans` SET `meal_type` = 'Dinner',    `start_time` = '19:00:00', `end_time` = '21:00:00' WHERE `name` = 'Breakfast + Dinner';
UPDATE `meal_plans` SET `meal_type` = 'Dinner',    `start_time` = '19:00:00', `end_time` = '21:00:00' WHERE `name` = 'Half Board';
UPDATE `meal_plans` SET `meal_type` = 'Lunch',     `start_time` = '12:00:00', `end_time` = '14:00:00' WHERE `name` = 'Full Board';
UPDATE `meal_plans` SET `meal_type` = 'Dinner',    `start_time` = '19:00:00', `end_time` = '21:00:00' WHERE `name` = 'All Inclusive';
UPDATE `meal_plans` SET `meal_type` = 'Breakfast', `start_time` = '06:30:00', `end_time` = '09:00:00' WHERE `name` = 'Picnic Breakfast';
UPDATE `meal_plans` SET `meal_type` = 'Dinner',    `start_time` = '19:30:00', `end_time` = '22:00:00' WHERE `name` = 'BBQ Dinner Under the Stars';
UPDATE `meal_plans` SET `meal_type` = 'Lunch',     `start_time` = '12:00:00', `end_time` = '14:00:00' WHERE `name` = 'Vegetarian Meal';
UPDATE `meal_plans` SET `meal_type` = 'Lunch',     `start_time` = '12:00:00', `end_time` = '14:00:00' WHERE `name` = 'Vegan Meal';
UPDATE `meal_plans` SET `meal_type` = 'Lunch',     `start_time` = '12:00:00', `end_time` = '14:00:00' WHERE `name` = 'Kids Meal';
UPDATE `meal_plans` SET `meal_type` = 'Dinner',    `start_time` = '19:00:00', `end_time` = '21:30:00' WHERE `name` = 'Sri Lankan Traditional Buffet';

-- 4. Drop foreign key constraint from `meal_plans` referencing `meal_times`
ALTER TABLE `meal_plans`
    DROP FOREIGN KEY `fk_meal_plans_time`;

-- 5. Drop index on `meal_time_id` and remove `meal_time_id` column
ALTER TABLE `meal_plans`
    DROP KEY `idx_meal_plans_time`,
    DROP COLUMN `meal_time_id`;

-- 6. Drop `meal_times` table completely
DROP TABLE IF EXISTS `meal_times`;
