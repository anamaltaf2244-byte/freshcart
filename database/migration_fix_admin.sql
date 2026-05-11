-- Run this once if you already imported the old SQL with the broken admin hash.
-- Resets the default admin login to: admin@freshcart.com / admin123
UPDATE `users`
SET `password` = '$2y$10$hJBzNWPtk1Mci9mrZ788POcigf9UTfdSxXTyRwgSoKZVpZUYtanmO',
    `role` = 'admin'
WHERE `email` = 'admin@freshcart.com';

-- If the admin row doesn't exist yet, insert it:
INSERT INTO `users` (`name`,`email`,`password`,`role`)
SELECT 'Admin','admin@freshcart.com','$2y$10$hJBzNWPtk1Mci9mrZ788POcigf9UTfdSxXTyRwgSoKZVpZUYtanmO','admin'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email`='admin@freshcart.com');
