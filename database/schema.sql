-- ================================
-- CREATE DATABASE IF NOT EXISTS
-- ================================
CREATE DATABASE IF NOT EXISTS sparqlean_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE sparqlean_db;

-- ================================
-- BOOKINGS TABLE
-- ================================
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(150) NOT NULL,
  `mobile` CHAR(10) NOT NULL,
  `service` VARCHAR(50) NOT NULL,
  `pickup_date` DATE NOT NULL,
  `time_slot` VARCHAR(25) NOT NULL,
  `instructions` TEXT,
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================
-- NOTIFICATION QUEUE (Whatsapp)
-- ================================
CREATE TABLE IF NOT EXISTS `notification_queue` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id` INT NOT NULL,
  `phone` VARCHAR(32) NOT NULL,
  `message` TEXT NOT NULL,
  `attempts` INT NOT NULL DEFAULT 0,
  `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_attempt_at` DATETIME NULL,
  INDEX (status),
  INDEX (booking_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================
-- RATE LIMIT (For spam/firewall)
-- ================================
CREATE TABLE IF NOT EXISTS `booking_rate_limit` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ip` VARCHAR(45) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (ip),
  INDEX (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ================================
-- BLOGS TABLE
-- ================================
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `excerpt` TEXT,
  `content` LONGTEXT,
  `featured_image` VARCHAR(255),
  `category` VARCHAR(100),
  `tags` VARCHAR(255),
  `author` VARCHAR(150) DEFAULT 'Admin',
  `read_time` VARCHAR(50) DEFAULT '2 min read',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('draft','published') DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================
-- INSERT DUMMY BLOG POSTS
-- ================================
INSERT INTO blogs (title, slug, excerpt, content, featured_image, category, tags, author, read_time, status)
VALUES
(
  'Top 5 Laundry Hacks to Save Time',
  'top-5-laundry-hacks',
  'Quick and easy laundry hacks to simplify your life.',
  '<p>These are the best laundry hacks you can use daily to save time and effort...</p>',
  'laundry-hacks.jpg',
  'Laundry Tips',
  'laundry,hacks,home',
  'Admin',
  '3 min read',
  'published'
),
(
  'How to Care for Delicate Fabrics',
  'care-for-delicate-fabrics',
  'Learn how to wash, dry, and care for sensitive fabrics without damage.',
  '<p>Delicate fabrics require special treatment. Follow this guide for best results...</p>',
  'delicate-fabrics.jpg',
  'Fabric Care',
  'fabric care,delicate,silk',
  'Admin',
  '4 min read',
  'published'
),
(
  'Dry Cleaning vs Wash & Fold – What’s Better?',
  'dry-cleaning-vs-wash-fold',
  'Understand the difference between dry cleaning and wash & fold services.',
  '<p>Both services have their advantages depending on your garment type...</p>',
  'dry-vs-wash.jpg',
  'Service Guide',
  'dry cleaning,wash fold,guide',
  'Admin',
  '5 min read',
  'published'
);
-- ================================
-- END OF SCHEMA.SQL
-- ================================
