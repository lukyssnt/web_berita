-- Database: `db_ipnu_ippnu`

CREATE DATABASE IF NOT EXISTS `db_ipnu_ippnu`;
USE `db_ipnu_ippnu`;

-- Table: Users (Admin/Editor/Penulis)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'editor', 'penulis') DEFAULT 'penulis',
    `image` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin (Password: admin123)
-- Pastikan hash password sesuai dengan yang digunakan di aplikasi (BCRYPT)
INSERT INTO `users` (`username`, `password`, `name`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Table: Categories
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `slug` VARCHAR(50) NOT NULL UNIQUE
);

-- Table: Posts (Berita & Opini)
CREATE TABLE IF NOT EXISTS `posts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `category_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `excerpt` TEXT,
    `content` LONGTEXT NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('published', 'draft', 'pending') DEFAULT 'pending',
    `views` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`)
);

-- Table: Events (Kegiatan)
CREATE TABLE IF NOT EXISTS `events` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `description` TEXT NOT NULL,
    `event_date` DATE NOT NULL,
    `location` VARCHAR(255) NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
);

-- Table: Galleries
CREATE TABLE IF NOT EXISTS `galleries` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: Gallery Images
CREATE TABLE IF NOT EXISTS `gallery_images` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `gallery_id` INT NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    FOREIGN KEY (`gallery_id`) REFERENCES `galleries`(`id`) ON DELETE CASCADE
);

-- Table: Quotes
CREATE TABLE IF NOT EXISTS `quotes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `content` TEXT NOT NULL,
    `author` VARCHAR(100) NOT NULL
);

-- Table: Settings (Pengaturan Website)
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(50) NOT NULL UNIQUE,
    `setting_value` TEXT DEFAULT NULL
);

-- Dummy Data for Categories
INSERT INTO `categories` (`name`, `slug`) VALUES 
('Berita', 'berita'),
('Opini Pelajar', 'opini-pelajar'),
('Kabar PC', 'kabar-pc'),
('Makesta', 'makesta'),
('Lakmud', 'lakmud');

-- Default Data for Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'PC IPNU IPPNU'),
('site_description', 'Website Resmi Pimpinan Cabang IPNU IPPNU'),
('contact_address', 'Jl. Keramat Raya No. 123'),
('contact_phone', '081234567890'),
('contact_email', 'admin@ipnuippnu.or.id'),
('social_facebook', 'https://facebook.com'),
('social_instagram', 'https://instagram.com'),
('social_youtube', 'https://youtube.com'),
('social_tiktok', 'https://tiktok.com'),
('logo_ipnu', ''),
('logo_ippnu', '');
