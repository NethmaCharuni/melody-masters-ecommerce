-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2026 at 04:52 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `melody_stores`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `parent_id`, `image_url`) VALUES
(1, 'Guitars', NULL, 'assets/images/products/guitar.jpeg'),
(2, 'Keyboards', NULL, 'assets/images/products/keyboards.jpeg'),
(3, 'Drums & Percussion', NULL, 'assets/images/products/drums and  percussion.jpeg'),
(4, 'Wind Instruments', NULL, 'assets/images/products/wind instruments.jpeg'),
(6, 'Digital Sheet Music', NULL, 'assets/images/products/digital sheet music.jpeg'),
(14, 'String Instruments', NULL, 'assets/images/products/string instruments,.jpeg'),
(16, 'guttar', NULL, 'uploads/categories/69a17fb1727dc.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `digital_products`
--

CREATE TABLE `digital_products` (
  `product_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `download_limit` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `digital_products`
--

INSERT INTO `digital_products` (`product_id`, `file_path`, `download_limit`) VALUES
(4, 'uploads/digital/blues_guide.png', 5),
(5, 'uploads/digital/piano_sonatas.png', 5);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','processing','shipped','completed','cancelled') DEFAULT 'pending',
  `shipping_address` varchar(255) NOT NULL,
  `shipping_city` varchar(100) NOT NULL,
  `shipping_postal_code` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `shipping_cost`, `status`, `shipping_address`, `shipping_city`, `shipping_postal_code`, `created_at`) VALUES
(1, 2, 599.98, 0.00, 'completed', 'New Road,Kanadharawa,', 'Medawachchiya', '50500', '2026-02-26 09:41:01'),
(2, 5, 1083.00, 0.00, 'pending', 'New Road,Kanadharawa,', 'Medawachchiya', '50500', '2026-02-27 10:02:55'),
(3, 5, 349.00, 0.00, 'pending', 'New Road,Kanadharawa,', 'Medawachchiya', '50500', '2026-02-27 10:08:28'),
(4, 6, 1598.00, 0.00, 'pending', 'CINEC Campus,Malabe', 'Malabe', '10115', '2026-02-27 17:36:55'),
(5, 6, 649.00, 0.00, 'pending', 'CINEC Campus,Malabe', 'Malabe', '10115', '2026-02-27 17:39:53'),
(6, 5, 998.00, 0.00, 'shipped', 'New Road,Kanadharawa,', 'Medawachchiya', '50500', '2026-02-28 09:11:10'),
(7, 7, 899.00, 0.00, 'pending', 'mathra', 'mathara', '100', '2026-02-28 09:25:47'),
(8, 7, 29.99, 15.00, 'pending', 'CINEC Campus,Malabe', 'Malabe', '10115', '2026-02-28 14:41:23'),
(9, 5, 29.99, 15.00, 'completed', 'New Road,Kanadharawa,', 'Medawachchiya', '50500', '2026-02-28 14:59:01'),
(10, 5, 24.99, 15.00, 'completed', 'New Road,Kanadharawa,', 'Medawachchiya', '50500', '2026-02-28 15:38:23'),
(11, 8, 748.00, 0.00, 'pending', 'CINEC Campus,Malabe', 'Malabe', '10115', '2026-03-01 16:54:26');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price_at_purchase` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price_at_purchase`) VALUES
(1, 1, 1, 2, 299.99),
(2, 2, 7, 1, 85.00),
(3, 2, 9, 1, 499.00),
(4, 2, 12, 1, 499.00),
(5, 3, 11, 1, 349.00),
(6, 4, 14, 2, 799.00),
(7, 5, 15, 1, 649.00),
(8, 6, 12, 2, 499.00),
(9, 7, 3, 1, 899.00),
(10, 8, 4, 1, 14.99),
(11, 9, 4, 1, 14.99),
(12, 10, 5, 1, 9.99),
(13, 11, 11, 1, 349.00),
(14, 11, 13, 1, 399.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `sku` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `is_digital` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `description`, `price`, `brand`, `stock_quantity`, `image_url`, `is_digital`, `created_at`) VALUES
(1, 1, 'GTR-001', 'Acoustic Dreadnought', 'A beautiful acoustic guitar with rich tone and mahogany body.', 299.99, 'Harmony', 8, 'assets/images/products/guitar.jpeg', 0, '2026-02-26 09:28:08'),
(2, 1, 'GTR-002', 'Electric Lead Pro', 'Versatile electric guitar with dual humbuckers and a sleek finish.', 549.00, 'FretKing', 5, 'assets/images/products/Electric Lead Pro.jpeg', 0, '2026-02-26 09:28:08'),
(3, 2, 'KEY-001', 'Pro Digital Piano 88', 'Weighted 88-key digital piano with authentic grand piano feel.', 899.00, 'Melodica', 2, 'assets/images/products/keyboards.jpeg', 0, '2026-02-26 09:28:08'),
(4, 6, 'SHE-001', 'Blues Improvisation Basics', 'Complete digital guide to learning blues improvisation on guitar.', 14.99, 'MasterClass', 999, 'assets/images/products/digital sheet music.jpeg', 1, '2026-02-26 09:28:08'),
(5, 6, 'SHE-002', 'Classical Piano Sonatas', 'PDF collection of the most famous classical piano sheet music.', 9.99, 'Heritage', 999, 'assets/images/products/sheet.jpeg', 1, '2026-02-26 09:28:08'),
(6, 3, 'DRM-001', 'Electronic Drum Kit V', 'Quiet and responsive electronic drum set for practice and performance.', 450.00, 'BeatMaster', 4, 'assets/images/products/Digital Drum Kit.jpeg', 0, '2026-02-26 09:28:08'),
(7, NULL, 'ACC-001', 'Padded Guitar Case', 'Rugged hardshell case with plush lining for ultimate protection.', 85.00, 'Armor', 14, 'assets/images/products/accessories.jpeg', 0, '2026-02-26 09:28:08'),
(9, 4, 'WND-001', 'Professional Saxophone', 'High-quality alto saxophone for students and professionals.', 499.00, 'Yamaha', 4, 'assets/images/products/wind instruments.jpeg', 0, '2026-02-27 07:38:36'),
(10, 14, 'STR-001', 'Classic Violin', 'Crafted violin set with case and bow.', 299.00, 'Stentor', 10, 'assets/images/products/string instruments,.jpeg', 0, '2026-02-27 07:38:36'),
(11, 1, 'GTR-ACO-02', 'Classic Acoustic Guitar', 'High-quality acoustic guitar perfect for strumming and fingerpicking.', 349.00, 'Woodland', 13, 'assets/images/products/guitar.jpeg', 0, '2026-02-27 09:46:06'),
(12, 1, 'GTR-ELE-02', 'Solid Body Electric', 'Classic solid body electric guitar with powerful pickups.', 499.00, 'Volt', 7, 'assets/images/products/electric.jpeg', 0, '2026-02-27 09:46:06'),
(13, 1, 'GTR-BAS-01', 'Standard Bass Guitar', '4-string bass guitar with deep, rich tone.', 399.00, 'Thump', 7, 'assets/images/products/bass guitars.jpeg', 0, '2026-02-27 09:46:06'),
(14, 2, 'KEY-DIG-02', 'Full Digital Piano', 'Full-size digital piano with weighted keys and authentic sound.', 799.00, 'Sonata', 3, 'assets/images/products/digital pianos.jpeg', 0, '2026-02-27 09:46:06'),
(15, 2, 'KEY-SYN-01', 'Analog Synthesizer', 'Versatile synthesizer for creating unique electronic sounds.', 649.00, 'Waveform', 5, 'assets/images/products/synthesizers.jpeg', 0, '2026-02-27 09:46:06'),
(16, 2, 'KEY-MID-01', 'USB MIDI Controller', 'Compact and responsive MIDI controller with drum pads.', 129.00, 'Command', 20, 'assets/images/products/MIDI controllers.jpeg', 0, '2026-02-27 09:46:06'),
(17, 3, 'DRM-ACO-01', 'Acoustic Drum Kit', 'Complete drum kit with cymbals and hardware.', 599.00, 'Rhythm Maker', 9, 'assets/images/products/acoustic drum kits.jpeg', 0, '2026-02-27 09:46:06'),
(18, 3, 'DRM-ELE-02', 'Advanced Electronic Drums', 'Quiet electronic drum set with mesh heads.', 699.00, 'SilentBeat', 5, 'assets/images/products/drums and  percussion.jpeg', 0, '2026-02-27 09:46:06'),
(19, 3, 'DRM-HAN-01', 'Handheld Percussion Set', 'Set includes tambourine, shakers, and claves.', 45.00, 'Percussio', 30, 'assets/images/products/handheld percussion.jpeg', 0, '2026-02-27 09:46:06'),
(20, 4, 'WND-FLU-01', 'Student Flute', 'Silver-plated flute perfect for beginners.', 199.00, 'AirTones', 12, 'assets/images/products/flute.jpeg', 0, '2026-02-27 09:46:06'),
(21, 4, 'WND-SAX-02', 'Alto Saxophone', 'Beautiful alto saxophone with rich tone.', 499.00, 'Yamaha', 7, 'assets/images/products/saxophone.jpeg', 0, '2026-02-27 09:46:06'),
(22, 4, 'WND-TRU-01', 'Bb Trumpet', 'Standard Bb trumpet with clear projection.', 249.00, 'BrassCraft', 10, 'assets/images/products/trumpet.jpeg', 0, '2026-02-27 09:46:06'),
(23, 14, 'STR-VIO-02', 'Acoustic Violin', 'Includes violin, bow, and case.', 149.00, 'Stentor', 15, 'assets/images/products/violin.jpeg', 0, '2026-02-27 09:46:06'),
(24, 14, 'STR-CEL-01', 'Full Size Cello', 'Rich sounding cello for intermediate players.', 899.00, 'Stentor', 3, 'assets/images/products/cello.jpeg', 0, '2026-02-27 09:46:06'),
(25, 14, 'STR-HAR-01', 'Standard Harp', 'Beautiful 22-string harp.', 450.00, 'Bardic', 2, 'assets/images/products/harp.jpeg', 0, '2026-02-27 09:46:06');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 2, 4, 'dfhio;phg', '2026-02-26 09:41:16'),
(2, 1, 2, 4, 'dfhio;phg', '2026-02-26 12:46:02'),
(3, 12, 5, 4, 'klj', '2026-02-27 10:08:49'),
(4, 11, 5, 5, 'bnm,', '2026-02-27 12:55:06'),
(5, 11, 5, 5, 'bnm,', '2026-02-27 13:00:39'),
(6, 11, 5, 5, 'bnm,', '2026-02-27 13:06:19'),
(7, 15, 6, 1, 'good', '2026-02-27 18:02:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('customer','staff','admin') DEFAULT 'customer',
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password_hash`, `role`, `address`, `city`, `postal_code`, `profile_image`, `created_at`) VALUES
(1, 'Nethma', 'Charuni', 'nethmacharuI@gmail.com', '$2y$10$yfmouJnbTrS19hGRUSV/Buig.COGR1SUNljJUULCrWnI3NLnWxGt2', 'customer', NULL, NULL, NULL, NULL, '2026-02-26 09:30:44'),
(2, 'nethma', 'samarakoon', 'samarakoon@gmail.com', '$2y$10$gkBRiuhD5LbVyPin8JVwleDcQseW6qExXrZTH1QtBT2Tcz62f8Sg.', 'customer', NULL, NULL, NULL, NULL, '2026-02-26 09:32:58'),
(3, 'System', 'Admin', 'admin@melodymasters.com', '$2y$10$O1yLL9TUPfkj0y8Mqc7Ne.nwfgiaGCgnJN8lymXmnZmfQuSjbY5UW', 'admin', NULL, NULL, NULL, NULL, '2026-02-26 13:25:01'),
(4, 'nethu', 'charuni', 'nethu@gmail.com', '$2y$10$rLgYv4RdoumJKqUcVIRS1.krIqBCrk7F5s5gFA1ZKxRth59RjhBMS', 'customer', NULL, NULL, NULL, NULL, '2026-02-27 06:41:25'),
(5, 'nethma', 'cha', 'nethma@gmail.com', '$2y$10$UsdK2853CKeHtri5xSNTKOZphVvfjQWqKsVxQEz1iKOVXr9lz84Au', 'customer', 'New Road,Kanadharawa,', 'Medawachchiya', '50500', 'uploads/profiles/profile_5_1772195935.jpeg', '2026-02-27 10:02:05'),
(6, 'charuni', 'charu', 'charu@gmail.com', '$2y$10$MLvGcYfl67GW4paEBok3uuXo6nrtFAFcPiT05LU9di8xcCl1EBmJq', 'customer', 'CINEC Campus,Malabe', 'Malabe', '10115', 'uploads/profiles/profile_6_1772215352.png', '2026-02-27 17:35:30'),
(7, 'denethna', 'ranasinha', 'denethmi@gmail.com', '$2y$10$tXzvodEbmNZPRTvgKkBFFuTiDAUhEDV9EweiACV1KtIr1aAmUxE1a', 'staff', 'CINEC Campus,Malabe', 'Malabe', '10115', 'uploads/profiles/profile_7_1772271089.png', '2026-02-28 09:22:30'),
(8, 'poojani', 'botheju', 'poojanibotheju@gmail.com', '$2y$10$VOEAxpZ0wdMJGjttojeUmeOwUnseAgTiUVGB5mL21FFI/1sAN/i5.', 'customer', NULL, NULL, NULL, NULL, '2026-03-01 16:50:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `digital_products`
--
ALTER TABLE `digital_products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `digital_products`
--
ALTER TABLE `digital_products`
  ADD CONSTRAINT `digital_products_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
