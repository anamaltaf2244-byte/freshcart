-- ====================================================================
-- FreshCart - Digital Grocery Store Database
-- ====================================================================

DROP DATABASE IF EXISTS `freshcart_db`;
CREATE DATABASE `freshcart_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `freshcart_db`;

-- ----------------------- USERS -----------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(20) NOT NULL,
  `email` VARCHAR(20) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `location` VARCHAR(150) DEFAULT NULL,
  `role` ENUM('user','admin') DEFAULT 'user',
  `google_id` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin: admin@freshcart.com / admin123
INSERT INTO `users` (`name`,`email`,`password`,`role`) VALUES
('Admin','admin@freshcart.com','$2y$10$hJBzNWPtk1Mci9mrZ788POcigf9UTfdSxXTyRwgSoKZVpZUYtanmO','admin');

-- ----------------------- CATEGORIES -----------------------
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(80) NOT NULL UNIQUE,
  `image` VARCHAR(500) DEFAULT NULL,
  `icon` VARCHAR(50) DEFAULT 'fa-tag'
) ENGINE=InnoDB;

INSERT INTO `categories` (`name`,`slug`,`image`,`icon`) VALUES
('Fruits','fruits','assets/images/categories/fruits.jpg','fa-apple-whole'),
('Vegetables','vegetables','assets/images/categories/vegetables.jpg','fa-carrot'),
('Wheat & Grains','wheat-grains','assets/images/categories/wheat-grains.jpg','fa-wheat-awn'),
('Rice','rice','assets/images/categories/rice.jpg','fa-bowl-rice'),
('Bread & Bakery','bread-bakery','assets/images/categories/bread-bakery.jpg','fa-bread-slice'),
('Pulses','pulses','assets/images/categories/pulses.jpg','fa-seedling'),
('Cold Drinks','cold-drinks','assets/images/categories/cold-drinks.jpg','fa-bottle-water'),
('Juices','juices','assets/images/categories/juices.jpg','fa-glass-water'),
('Home Accessories','home-accessories','assets/images/categories/home-accessories.jpg','fa-house');

-- ----------------------- PRODUCTS -----------------------
CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) NOT NULL,
  `unit` VARCHAR(20) DEFAULT 'kg',
  `stock` INT DEFAULT 0,
  `image` VARCHAR(500),
  `is_featured` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `products` (`category_id`,`name`,`description`,`price`,`unit`,`stock`,`image`,`is_featured`) VALUES
-- Fruits
(1,'Fresh Apples','Crisp & juicy red apples, hand-picked.',180.00,'kg',120,'assets/images/products/apples.jpg',1),
(1,'Bananas','Sweet ripe bananas, rich in potassium.',80.00,'dozen',150,'assets/images/products/bananas.jpg',1),
(1,'Oranges','Citrus oranges full of vitamin C.',140.00,'kg',100,'assets/images/products/oranges.jpg',0),
(1,'Mangoes','Sweet seasonal mangoes.',250.00,'kg',80,'assets/images/products/mangoes.jpg',1),
(1,'Strawberries','Fresh strawberries, premium grade.',320.00,'box',60,'assets/images/products/strawberries.jpg',0),
-- Vegetables
(2,'Tomatoes','Farm-fresh red tomatoes.',60.00,'kg',200,'assets/images/products/tomatoes.jpg',1),
(2,'Potatoes','Quality potatoes, pesticide free.',45.00,'kg',300,'assets/images/products/potatoes.jpg',0),
(2,'Onions','Crunchy red onions.',55.00,'kg',250,'assets/images/products/onions.jpg',0),
(2,'Carrots','Organic crunchy carrots.',70.00,'kg',150,'assets/images/products/carrots.jpg',1),
(2,'Spinach','Fresh leafy green spinach.',40.00,'bunch',120,'assets/images/products/spinach.jpg',0),
-- Wheat & Grains
(3,'Whole Wheat Flour','Premium chakki atta, 5kg pack.',420.00,'5kg',80,'assets/images/products/wheat-flour.jpg',1),
(3,'Oats','Healthy rolled oats for breakfast.',280.00,'1kg',90,'assets/images/products/oats.jpg',0),
(3,'Corn Flour','Fine yellow corn flour.',150.00,'1kg',100,'assets/images/products/corn-flour.jpg',0),
-- Rice
(4,'Basmati Rice','Long-grain premium basmati, 5kg.',950.00,'5kg',70,'assets/images/products/basmati-rice.jpg',1),
(4,'Brown Rice','Whole-grain brown rice, 1kg.',220.00,'1kg',90,'assets/images/products/brown-rice.jpg',0),
(4,'Jasmine Rice','Fragrant Thai jasmine rice, 1kg.',280.00,'1kg',60,'assets/images/products/jasmine-rice.jpg',0),
-- Bread & Bakery
(5,'White Bread','Soft sandwich bread loaf.',90.00,'loaf',100,'assets/images/products/white-bread.jpg',1),
(5,'Whole Wheat Bread','Healthy whole wheat loaf.',110.00,'loaf',80,'assets/images/products/whole-wheat-bread.jpg',0),
(5,'Croissants','Buttery flaky croissants, pack of 4.',180.00,'pack',50,'assets/images/products/croissants.jpg',1),
(5,'Bagels','Fresh bagels, pack of 6.',160.00,'pack',60,'assets/images/products/bagels.jpg',0),
-- Pulses
(6,'Chickpeas','Premium chana / chickpeas.',180.00,'1kg',100,'assets/images/products/chickpeas.jpg',1),
(6,'Lentils (Masoor)','Red lentils, cleaned & sorted.',160.00,'1kg',120,'assets/images/products/lentils.jpg',0),
(6,'Black Beans','Hearty black beans.',200.00,'1kg',80,'assets/images/products/black-beans.jpg',0),
(6,'Kidney Beans','Premium rajma / kidney beans.',210.00,'1kg',90,'assets/images/products/kidney-beans.jpg',1),
-- Cold Drinks
(7,'Coca Cola','Classic 1.5L bottle.',120.00,'1.5L',150,'assets/images/products/cola.jpg',1),
(7,'Pepsi','Refreshing Pepsi 1.5L.',115.00,'1.5L',140,'assets/images/products/pepsi.jpg',0),
(7,'Sprite','Lemon-lime soda 1.5L.',115.00,'1.5L',130,'assets/images/products/sprite.jpg',0),
(7,'Mineral Water','Pure mineral water 1L pack of 6.',180.00,'pack',200,'assets/images/products/mineral-water.jpg',0),
-- Juices
(8,'Orange Juice','Fresh squeezed orange juice, 1L bottle.',180.00,'1L',80,'assets/images/products/orange-juice.jpg',1),
(8,'Apple Juice','100% pure apple juice, 1L bottle.',190.00,'1L',70,'assets/images/products/apple-juice.jpg',1),
(8,'Mango Juice','Sweet ripe mango juice, 1L bottle.',200.00,'1L',75,'assets/images/products/mango-juice.jpg',1),
(8,'Mixed Fruit Juice','Refreshing mixed fruit juice, 1L bottle.',210.00,'1L',60,'assets/images/products/mixed-juice.jpg',0);

-- ----------------------- CART -----------------------
CREATE TABLE `cart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_user_product` (`user_id`,`product_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------- ORDERS -----------------------
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `status` ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `address` TEXT NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `payment_method` VARCHAR(40) DEFAULT 'COD',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------- CONTACT MESSAGES -----------------------
CREATE TABLE `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- ----------------------- FEEDBACKS -----------------------
CREATE TABLE `feedbacks` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `rating` TINYINT NOT NULL DEFAULT 5,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
