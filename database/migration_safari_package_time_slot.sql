-- Migration: link safari packages to a fixed time slot.
-- Run this once against an existing database:
--   mysql -u root yala_safari < database/migration_safari_package_time_slot.sql

ALTER TABLE `safari_packages`
    ADD COLUMN `time_slot_id` INT UNSIGNED NULL AFTER `description`,
    ADD KEY `idx_safari_packages_slot` (`time_slot_id`),
    ADD CONSTRAINT `fk_safari_packages_slot`
        FOREIGN KEY (`time_slot_id`) REFERENCES `safari_time_slots` (`id`) ON DELETE SET NULL;

-- Map seeded packages to their natural time slot.
UPDATE `safari_packages` SET `time_slot_id` = 1
WHERE `name` IN ('Morning Safari', 'Bird Watching Safari', 'Sloth Bear Safari', 'Family Wildlife Safari');

UPDATE `safari_packages` SET `time_slot_id` = 2
WHERE `name` IN ('Evening Safari', 'Leopard Tracking Safari', 'Elephant Watching Safari', 'Wildlife Photography Safari');

UPDATE `safari_packages` SET `time_slot_id` = 3
WHERE `name` IN ('Full Day Safari', 'Jeep Safari + Picnic Lunch');

UPDATE `safari_packages` SET `time_slot_id` = 4
WHERE `name` IN ('Night Nature Walk', 'Camping Experience');
