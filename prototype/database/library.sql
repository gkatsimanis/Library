-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 04:40 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



--
-- Database: `library`
--
CREATE DATABASE IF NOT EXISTS `library`
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE `library`;
-- --------------------------------------------------------

--
-- Table structure for table `books`
--
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `books`;
SET FOREIGN_KEY_CHECKS = 1;
CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `author` varchar(200) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `inventory_code` varchar(40) NOT NULL UNIQUE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
  
-- --------------------------------------------------------
INSERT INTO `books` (id, title, author, isbn, inventory_code) VALUES
(1, 'Το Νησί', 'Βικτόρια Χίσλοπ', '9789604612345', 'PAT-001'),
(2, 'Ο Μικρός Πρίγκιπας', 'Antoine de Saint-Exupéry', '9780156012195', 'PAT-002');
--
-- Table structure for table `reservations`
--
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `reservations`;
SET FOREIGN_KEY_CHECKS = 1;
CREATE TABLE `reservations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('active','cancelled','completed') NOT NULL DEFAULT 'active',
  `reserved_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `book_id`, `status`, `reserved_at`) VALUES
(1, 1, 1, 'active', '2026-11-27 16:40:00'),
(2, 2, 2, 'active', '2026-11-27 16:40:00');

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `loans`;
SET FOREIGN_KEY_CHECKS = 1;
CREATE TABLE `loans` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `loan_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `due_date` timestamp NOT NULL,
  `returned_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `roles`;
SET FOREIGN_KEY_CHECKS = 1;
CREATE TABLE `roles` (
  `id` TINYINT UNSIGNED NOT NULL,
  `name` varchar(30) NOT NULL,
  PRIMARY KEY (`id`), 
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'member'),
(2, 'librarian');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role_id` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  CONSTRAINT `fk_users_role`
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `created_at`, `updated_at`, `role_id`) VALUES
(1, 'test1', 'test1@gmail.com', '$2y$10$NelypdagXfelIJMiHIYtD.Mrqtl.ltOrappNx9Ssy3Cm/VFegmS3K', '2026-11-15 08:45:54', '2026-11-15 08:45:54', 1),
(2, 'test2', 'test2@gmail.com', '$2y$10$ObWJUYYnUjVXLyVbqoKhhe5t/r1vnaY5YlvVMJ5l8o7KuSHaMOj5K', '2026-11-15 08:46:29', '2026-11-15 08:46:29', 2);

ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_reservations_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reservations_book`
    FOREIGN KEY (`book_id`) REFERENCES `books` (`id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE;

ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loans_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  ADD CONSTRAINT `fk_loans_book`
    FOREIGN KEY (`book_id`) REFERENCES `books` (`id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE;

COMMIT;