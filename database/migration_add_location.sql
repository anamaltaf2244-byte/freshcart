-- Run once on existing databases to add the new Location field
ALTER TABLE `users` ADD COLUMN `location` VARCHAR(150) DEFAULT NULL AFTER `address`;
