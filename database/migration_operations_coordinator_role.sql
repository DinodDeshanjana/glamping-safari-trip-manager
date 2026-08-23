-- ---------------------------------------------------------------------
-- Migration: Merge "Safari Manager" into "Operations Coordinator"
-- The Operations Coordinator is the single staff role that manages
-- BOTH safari dispatch (vehicles, assignments) AND meal plans.
--
-- Safe to run once on any existing database:
--   mysql -u root yala_safari < database/migration_operations_coordinator_role.sql
-- (Windows/WAMP: Get-Content -Raw database\migration_operations_coordinator_role.sql | mysql -u root yala_safari)
-- Idempotent: re-running this file makes no further changes.
-- ---------------------------------------------------------------------

-- 1) If an "Operations Coordinator" role ALREADY exists alongside the legacy
--    "Safari Manager" one (older partial attempt): move its staff over first,
--    then drop the legacy row so the rename in step 2 cannot collide with
--    the unique key on roles.role_name.
UPDATE `users` u
JOIN `roles` legacy ON legacy.`id` = u.`role_id`
SET u.`role_id` = (SELECT id FROM `roles` WHERE `role_name` = 'Operations Coordinator')
WHERE legacy.`role_name` = 'Safari Manager'
  AND EXISTS (SELECT 1 FROM (SELECT `id` FROM `roles` WHERE `role_name` = 'Operations Coordinator') AS target);

DELETE FROM `roles`
WHERE `role_name` = 'Safari Manager'
  AND EXISTS (SELECT 1 FROM (SELECT `id` FROM `roles` WHERE `role_name` = 'Operations Coordinator') AS target);

-- 2) Rename the legacy "Safari Manager" role to "Operations Coordinator".
--    Renaming keeps the original role id, so every existing staff account
--    (users.role_id) continues to work untouched.
UPDATE `roles`
SET `role_name` = 'Operations Coordinator'
WHERE `role_name` = 'Safari Manager';

-- 3) Safety net for databases that never had either staff role.
INSERT INTO `roles` (`role_name`)
SELECT 'Operations Coordinator'
WHERE NOT EXISTS (SELECT 1 FROM `roles` WHERE `role_name` = 'Operations Coordinator');

-- 4) Clean-up for older partial attempts that created a SECOND, higher-id
--    "Operations Coordinator" role: point its users at the primary role...
UPDATE `users` u
JOIN `roles` dup ON dup.`id` = u.`role_id`
SET u.`role_id` = (SELECT MIN(id) FROM `roles` WHERE `role_name` = 'Operations Coordinator')
WHERE dup.`role_name` = 'Operations Coordinator'
  AND dup.`id` <> (SELECT MIN(id) FROM `roles` WHERE `role_name` = 'Operations Coordinator');

-- ...then remove the leftover duplicate role rows.
DELETE r FROM `roles` r
JOIN (
    SELECT MIN(`id`) AS keep_id
    FROM `roles`
    WHERE `role_name` = 'Operations Coordinator'
    GROUP BY `role_name`
    HAVING COUNT(*) > 1
) d ON d.keep_id <> r.id
WHERE r.`role_name` = 'Operations Coordinator';

-- 5) Refresh the demo coordinator login (password stays Demo@123).
--    5a) If BOTH the old demo login and a new one exist (older partial
--        attempt), drop the redundant old account first so the rename in
--        5b) cannot collide with the unique key on users.email.
DELETE FROM `users`
WHERE `email` = 'safarimanager@demo.lk'
  AND EXISTS (
      SELECT 1 FROM (SELECT `email` FROM `users` WHERE `email` = 'operations@demo.lk') AS existing
  );

--    5b) Rename the surviving old demo account to the new identity.
UPDATE `users`
SET `full_name` = 'Operations Coordinator',
    `email`     = 'operations@demo.lk'
WHERE `email` = 'safarimanager@demo.lk';

-- 6) Fallback: create the demo login if it does not exist yet.
INSERT INTO `users` (`full_name`, `email`, `phone`, `password_hash`, `role_id`)
SELECT 'Operations Coordinator', 'operations@demo.lk', '0773333333',
       '$2y$10$upyEc2U2Yhv.qJGM7TJvwOE8hZQ6QjFFVKqFsqPXkuBx357h3sgEe',
       (SELECT `id` FROM `roles` WHERE `role_name` = 'Operations Coordinator')
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email` = 'operations@demo.lk');
