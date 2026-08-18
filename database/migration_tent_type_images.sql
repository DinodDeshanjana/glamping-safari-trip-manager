-- ---------------------------------------------------------------------
-- Migration: tent_type_images (gallery images per tent type)
-- Run this once on an existing database:
--   mysql -u root < database/migration_tent_type_images.sql
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tent_type_images` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tent_type_id` INT UNSIGNED NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_tti_type` (`tent_type_id`),
    CONSTRAINT `fk_tti_type` FOREIGN KEY (`tent_type_id`) REFERENCES `tent_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed: reuse the existing default tent images already shipped with the app.
INSERT INTO `tent_type_images` (`tent_type_id`, `image_path`, `sort_order`)
SELECT tt.id, CONCAT('/assets/images/Tent/', img.f), img.ord - 1
FROM `tent_types` tt
JOIN (
    SELECT 1 AS ord, '279124493.jpg' AS f UNION ALL
    SELECT 2, '320214946.jpg' UNION ALL
    SELECT 3, '320214986.jpg' UNION ALL
    SELECT 4, '358510152.jpg' UNION ALL
    SELECT 5, '358510579.jpg' UNION ALL
    SELECT 6, '358513087.jpg' UNION ALL
    SELECT 7, '358513120.jpg' UNION ALL
    SELECT 8, '279124493.jpg'
) img ON img.ord = tt.id
WHERE NOT EXISTS (
    SELECT 1 FROM `tent_type_images` tti WHERE tti.tent_type_id = tt.id
);