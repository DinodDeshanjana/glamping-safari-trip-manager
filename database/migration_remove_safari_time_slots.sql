-- Migration: Remove `safari_time_slots` table and embed safari_type, start_time, and end_time directly into `safari_packages`
-- Also remove `time_slot_id` from `safari_packages` and `safaris`

-- 1. Add `safari_type`, `start_time`, and `end_time` to `safari_packages` if they don't exist
SET @col_safari_type = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'safari_packages' AND COLUMN_NAME = 'safari_type');
SET @sql_add_cols = IF(@col_safari_type = 0,
    "ALTER TABLE `safari_packages`
        ADD COLUMN `safari_type` ENUM('Morning','Evening','Full Day','Night') NOT NULL DEFAULT 'Morning' AFTER `name`,
        ADD COLUMN `start_time` TIME NOT NULL DEFAULT '06:00:00' AFTER `safari_type`,
        ADD COLUMN `end_time` TIME NOT NULL DEFAULT '09:00:00' AFTER `start_time`;",
    "SELECT 'safari_packages columns already added' AS info;");
PREPARE stmt_add_cols FROM @sql_add_cols;
EXECUTE stmt_add_cols;
DEALLOCATE PREPARE stmt_add_cols;

-- 2. Migrate existing times and types from `safari_time_slots` into `safari_packages`
SET @table_slots = (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'safari_time_slots');
SET @col_pkg_slot = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'safari_packages' AND COLUMN_NAME = 'time_slot_id');
SET @sql_migrate = IF(@table_slots > 0 AND @col_pkg_slot > 0,
    "UPDATE `safari_packages` sp
     JOIN `safari_time_slots` st ON st.id = sp.time_slot_id
     SET sp.safari_type = st.slot_name,
         sp.start_time = st.start_time,
         sp.end_time = st.end_time;",
    "SELECT 'Skipping data migration as tables/columns already updated' AS info;");
PREPARE stmt_migrate FROM @sql_migrate;
EXECUTE stmt_migrate;
DEALLOCATE PREPARE stmt_migrate;

-- 3. Drop foreign key and column `time_slot_id` from `safaris`
SET @fk_safaris = (SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'safaris' AND COLUMN_NAME = 'time_slot_id' AND REFERENCED_TABLE_NAME = 'safari_time_slots' LIMIT 1);
SET @sql_drop_fk_safaris = IF(@fk_safaris IS NOT NULL,
    CONCAT('ALTER TABLE `safaris` DROP FOREIGN KEY `', @fk_safaris, '`;'),
    "SELECT 'No FK on safaris.time_slot_id' AS info;");
PREPARE stmt_fk_safaris FROM @sql_drop_fk_safaris;
EXECUTE stmt_fk_safaris;
DEALLOCATE PREPARE stmt_fk_safaris;

SET @col_safari_slot = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'safaris' AND COLUMN_NAME = 'time_slot_id');
SET @sql_drop_safari_slot = IF(@col_safari_slot > 0,
    "ALTER TABLE `safaris` DROP COLUMN `time_slot_id`;",
    "SELECT 'safaris.time_slot_id already dropped' AS info;");
PREPARE stmt_drop_safari_slot FROM @sql_drop_safari_slot;
EXECUTE stmt_drop_safari_slot;
DEALLOCATE PREPARE stmt_drop_safari_slot;

-- 4. Drop foreign key, index, and column `time_slot_id` from `safari_packages`
SET @fk_pkg = (SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'safari_packages' AND COLUMN_NAME = 'time_slot_id' AND REFERENCED_TABLE_NAME = 'safari_time_slots' LIMIT 1);
SET @sql_drop_fk_pkg = IF(@fk_pkg IS NOT NULL,
    CONCAT('ALTER TABLE `safari_packages` DROP FOREIGN KEY `', @fk_pkg, '`;'),
    "SELECT 'No FK on safari_packages.time_slot_id' AS info;");
PREPARE stmt_drop_fk_pkg FROM @sql_drop_fk_pkg;
EXECUTE stmt_drop_fk_pkg;
DEALLOCATE PREPARE stmt_drop_fk_pkg;

SET @idx_pkg = (SELECT INDEX_NAME FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'safari_packages' AND COLUMN_NAME = 'time_slot_id' LIMIT 1);
SET @sql_drop_idx_pkg = IF(@idx_pkg IS NOT NULL,
    CONCAT('ALTER TABLE `safari_packages` DROP INDEX `', @idx_pkg, '`;'),
    "SELECT 'No index on safari_packages.time_slot_id' AS info;");
PREPARE stmt_drop_idx_pkg FROM @sql_drop_idx_pkg;
EXECUTE stmt_drop_idx_pkg;
DEALLOCATE PREPARE stmt_drop_idx_pkg;

SET @col_pkg_slot2 = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'safari_packages' AND COLUMN_NAME = 'time_slot_id');
SET @sql_drop_pkg_slot = IF(@col_pkg_slot2 > 0,
    "ALTER TABLE `safari_packages` DROP COLUMN `time_slot_id`;",
    "SELECT 'safari_packages.time_slot_id already dropped' AS info;");
PREPARE stmt_drop_pkg_slot FROM @sql_drop_pkg_slot;
EXECUTE stmt_drop_pkg_slot;
DEALLOCATE PREPARE stmt_drop_pkg_slot;

-- 5. Drop `safari_time_slots` table completely
DROP TABLE IF EXISTS `safari_time_slots`;
