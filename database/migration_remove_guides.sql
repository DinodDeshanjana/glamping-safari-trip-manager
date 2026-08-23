-- ---------------------------------------------------------------------
-- Migration: Remove the "guides" feature entirely.
-- The system no longer tracks safari guides - game drives are dispatched
-- with vehicles only. This drops the guides table and removes the
-- guide_id column from safari_assignments.
--
-- Safe to run once on any existing database:
--   mysql -u root yala_safari < database/migration_remove_guides.sql
-- (Windows/WAMP: Get-Content -Raw database\migration_remove_guides.sql | mysql -u root yala_safari)
-- Idempotent: re-running this file makes no further changes.
-- ---------------------------------------------------------------------

-- 1) Detach any existing guide assignments so safaris stay usable
--    (they simply become vehicle-only / pending until a jeep is set).
UPDATE `safari_assignments`
SET `status` = IF(`vehicle_id` IS NULL, 'pending', 'assigned')
WHERE `guide_id` IS NOT NULL;

-- 2) Drop the guide_id foreign key + column from safari_assignments.
--    Guarded with information_schema checks so it is safe to re-run.
SET @fk_exists = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'safari_assignments'
      AND CONSTRAINT_NAME = 'fk_assignments_guide'
);
SET @sql = IF(@fk_exists > 0,
    'ALTER TABLE `safari_assignments` DROP FOREIGN KEY `fk_assignments_guide`',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @idx_exists = (
    SELECT COUNT(DISTINCT INDEX_NAME)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'safari_assignments'
      AND INDEX_NAME = 'idx_assignments_guide'
);
SET @sql = IF(@idx_exists > 0,
    'ALTER TABLE `safari_assignments` DROP INDEX `idx_assignments_guide`',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @col_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'safari_assignments'
      AND COLUMN_NAME = 'guide_id'
);
SET @sql = IF(@col_exists > 0,
    'ALTER TABLE `safari_assignments` DROP COLUMN `guide_id`',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 3) Drop the guides table itself.
DROP TABLE IF EXISTS `guides`;
