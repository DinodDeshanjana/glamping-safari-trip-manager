-- ---------------------------------------------------------------------
-- Migration: safari_package_images (gallery images per safari package)
-- Run this once on an existing database:
--   mysql -u root yala_safari < database/migration_safari_package_images.sql
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `safari_package_images` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `safari_package_id` INT UNSIGNED NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_spi_package` (`safari_package_id`),
    CONSTRAINT `fk_spi_package` FOREIGN KEY (`safari_package_id`) REFERENCES `safari_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed: reuse the default safari photos already shipped with the app.
INSERT INTO `safari_package_images` (`safari_package_id`, `image_path`, `sort_order`)
SELECT sp.id, CONCAT('/assets/images/Tent/', img.f), img.ord - 1
FROM `safari_packages` sp
JOIN (
    SELECT 1 AS ord, '279124493.jpg' AS f UNION ALL
    SELECT 2, '320214946.jpg' UNION ALL
    SELECT 3, '320214986.jpg' UNION ALL
    SELECT 4, '358510152.jpg' UNION ALL
    SELECT 5, '358510579.jpg' UNION ALL
    SELECT 6, '358513087.jpg' UNION ALL
    SELECT 7, '358513120.jpg' UNION ALL
    SELECT 8, '279124493.jpg' UNION ALL
    SELECT 9, '320214946.jpg' UNION ALL
    SELECT 10, '320214986.jpg' UNION ALL
    SELECT 11, '358510152.jpg' UNION ALL
    SELECT 12, '358510579.jpg'
) img ON img.ord = sp.id
WHERE NOT EXISTS (
    SELECT 1 FROM `safari_package_images` spi WHERE spi.safari_package_id = sp.id
);