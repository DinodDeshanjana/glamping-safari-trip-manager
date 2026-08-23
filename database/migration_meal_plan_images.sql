-- ---------------------------------------------------------------------
-- Migration: meal_plan_images (gallery images per meal plan)
-- Run this once on an existing database:
--   mysql -u root yala_safari < database/migration_meal_plan_images.sql
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `meal_plan_images` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `meal_plan_id` INT UNSIGNED NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_mpi_plan` (`meal_plan_id`),
    CONSTRAINT `fk_mpi_plan` FOREIGN KEY (`meal_plan_id`) REFERENCES `meal_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
