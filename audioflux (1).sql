-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 08, 2025 at 12:02 PM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `audioflux`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `username`, `password`, `created_at`) VALUES
(1, 'pankaj', 'pankajmm@gmail.com', 'pankaj', '$2y$10$KuP64LlDiIPxatEGkvnT4ukbNgV3mQIH3QIrN12FiPOiOJ4Vif1ca', '2025-10-03 16:14:35'),
(2, 'pankaj', 'pankajmm35@gmail.com', 'jaydip', '$2y$10$gF7eO8oxleE7gBUxG.OruOQETPhZ/qbcGlBao2V0.avUyN9xJRJSW', '2025-10-04 06:59:19'),
(3, 'PAL VIVEKBHAI', 'palvivek0304@gmail.com', 'Vivek', '$2y$10$lvW9.G4YyTxg34QioyFNZ.YWDrjyZ6kEJptlbW9WtQ7EMGi81BTCO', '2025-10-04 13:25:31');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `cart_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_type` enum('pet','food','headphones') COLLATE utf8mb4_general_ci NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`cart_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `product_type`, `quantity`) VALUES
(8, 12, 1, 'headphones', 1),
(12, 14, 8, 'headphones', 1),
(13, 14, 7, 'headphones', 1);

-- --------------------------------------------------------

--
-- Table structure for table `headphones`
--

DROP TABLE IF EXISTS `headphones`;
CREATE TABLE IF NOT EXISTS `headphones` (
  `id` int NOT NULL AUTO_INCREMENT,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `brand` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `model` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('Over-ear','On-ear','In-ear') COLLATE utf8mb4_general_ci NOT NULL,
  `connectivity` enum('Wired','Wireless','Bluetooth') COLLATE utf8mb4_general_ci NOT NULL,
  `stock` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `headphones`
--

INSERT INTO `headphones` (`id`, `image`, `brand`, `model`, `type`, `connectivity`, `stock`, `price`, `description`, `created_at`) VALUES
(4, '../Products/boat 100.webp', 'boat ', '100 wired', 'In-ear', 'Wired', 12, 499.00, 'Boat wired headset 0.5mm audio jack and bass', '2025-10-06 09:13:56'),
(5, '../Products/apple.jpg', 'APPLE ', 'iphone wired', 'In-ear', 'Wired', 5, 899.00, 'iphone wired heaset with noise cancellation', '2025-10-06 09:14:14'),
(6, '../Products/Kdm k226.webp', 'KDM', 'k226', 'In-ear', 'Wired', 12, 249.00, 'kdm wired headset 0.5mm audiojack and clear audio bass ', '2025-10-06 09:29:40'),
(7, '../Products/realme buds 2.jpg', 'Realme', 'buds 2', 'In-ear', 'Wired', 32, 1299.00, 'realme buds 2 wired headset wired connnectivity ', '2025-10-06 09:32:10'),
(8, '../Products/vivo 160.webp', 'vivo', '160', 'In-ear', 'Wired', 10, 499.00, 'XE160 Earphones with 3.5mm jack& mic compatible with smartphone', '2025-10-06 09:33:40'),
(9, '../Products/apple on ear.jpg', 'Apple', 'Airpodes Max', 'On-ear', 'Wireless', 5, 19999.00, 'Apple Airpodes Max Wireless Over-Ear Headphones, ANC, Transparency Mode, Spatial Audio, Digital Crown for Volume Control, Up to 20H of Playback, Soft Memory Foam Earcups', '2025-10-06 09:46:13'),
(10, '../Products/realme on ear.jpg', 'Realme', 'Techlife Studio H1', 'On-ear', 'Wireless', 4, 2499.00, 'realme TechLife Studio H1 Over The Ear Over Ear Wireless Headphone with 70Hours Playtime 360° Spatial Audio, 40mm Drivers, 80ms Superlow Latency, 43 dB Adaptive ANC-Black', '2025-10-06 09:49:20'),
(11, '../Products/kdm km750h.webp', 'KDM', 'Km750h', 'On-ear', 'Wireless', 15, 899.00, 'KDM KM-750h Wireless Headphone 10H Music Time Hi-Fi Stereo Bluetooth  (White, On the Ear)\r\n', '2025-10-06 09:51:28'),
(12, '../Products/sony MDR.jpg', 'sony', 'MDR-ZX220BTH', 'On-ear', 'Wireless', 12, 2999.00, 'SONY MDR-ZX220BTH Wireless bluetooth Headphone', '2025-10-06 10:03:44'),
(13, '../Products/sony MDR.jpg', 'sony', 'MDR-ZX220BTH', 'On-ear', 'Wireless', 12, 2999.00, 'SONY MDR-ZX220BTH Wireless bluetooth Headphone', '2025-10-06 10:03:56');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `order_date` datetime DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `phone` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `address` text COLLATE utf8mb4_general_ci NOT NULL,
  `city` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `state` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `pincode` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `total_amount`, `payment_status`, `phone`, `address`, `city`, `state`, `pincode`) VALUES
(53, 12, '2025-10-03 22:45:46', 986.00, 'paid', '8980441087', 'surendranagar', 'ki hal', 'gujrat', '363030'),
(54, 12, '2025-10-03 22:49:26', 88.00, 'pending', '8980441087', 'surendranagar', 'wadhwan', 'gujrat', '363030'),
(55, 12, '2025-10-03 22:56:26', 898.00, 'pending', '7383457003', 'surendranagar', 'ki hal', 'gujrat', '363030'),
(56, 12, '2025-10-03 22:58:35', 898.00, 'pending', '8980441087', 'surendranagar', 'wadhwan', 'gujrat', '363030'),
(57, 12, '2025-10-03 23:02:51', 898.00, 'pending', '7383457003', 'surendranagar', 'wadhwan', 'gujrat', '363030'),
(58, 14, '2025-10-05 15:27:08', 55000.00, 'paid', '2164632454', 'palvivek0304@gmail.com', 'fdsfgdt', 'jbyih', 'jhbhg');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `order_item_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `product_type` enum('pet','food') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`order_item_id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `product_type`, `quantity`, `price`) VALUES
(17, 53, 2, '', 1, 88.00),
(18, 53, 1, '', 1, 898.00),
(19, 54, 2, '', 1, 88.00),
(20, 55, 1, '', 1, 898.00),
(21, 56, 1, '', 1, 0.00),
(22, 56, 1, '', 1, 898.00),
(23, 57, 1, '', 1, 898.00),
(24, 58, 3, '', 1, 55000.00);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `review_id` int NOT NULL AUTO_INCREMENT,
  `user_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `rating` int NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_name`, `rating`, `message`, `created_at`) VALUES
(1, 'Pankaj', 4, 'good', '2025-10-03 17:18:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `fname` text COLLATE utf8mb4_general_ci NOT NULL,
  `lname` text COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Mno` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fname`, `lname`, `email`, `Mno`, `password`, `username`) VALUES
(12, 'pankaj', 'watashi', 'pankajmm35@gmail.com', '787645', '$2y$10$WYDDm78wzTtCox/ix5.MtOI521Ll5qjuxaqvxq8Sq.VaUi7CGLKIi', 'pankaj'),
(13, 'jaydeep', ' pankaj', 'haha@gmail.com', '88373', '$2y$10$4DvdzrPgkz.TzunRv1Cc6eOo8mGOd6ytELmDkpLFFwdeOlKUWkYl2', 'jaydip'),
(14, 'PAL', 'VIVEKBHAI', 'palvivek0304@gmail.com', '2164632454', '$2y$10$W89X6JATh7iAFQMmPi3asuNSJR4A2gF6K.eiLGrFFZUurNeHYM8JK', 'Vivek');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
