-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2026 at 11:02 PM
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
-- Database: `ecommerce_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `email`, `password`, `created_at`) VALUES
(5, 'Admin PRMG', 'admin.prmg@gmail.com', '$2y$10$vTXkEuLPi1eXKSiuybTOjeKD7i7dNT3oPulkaNXfBUqVTqo2rH6DO', '2025-09-15 07:20:45'),
(7, 'User', 'user@gmail.com', '$2y$10$yc08FtTECUyrczIIZ/Was.f8Job6/jEIehB/ZiWsdsx0kJCGQiShS', '2025-11-06 20:44:26');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `order_status` varchar(50) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_phone`, `customer_address`, `total_amount`, `customer_id`, `order_status`, `created_at`) VALUES
(3, 'Admin PRMG', '09876543321', 'SR', 1064.48, 5, 'Completed', '2025-11-06 13:38:19'),
(4, 'Admin PRMG', '6788', 'PP\r\n', 1299.00, 5, 'Shipped', '2025-11-06 13:43:36'),
(5, 'User', '8999', 'SS', 2640.50, 7, 'Cancelled', '2025-11-06 13:45:17'),
(6, 'Admin PRMG', '988888', 'RA', 85.00, 5, 'Pending', '2025-11-06 13:49:41'),
(7, 'User', '787799', 'gf', 2598.00, 7, 'Pending', '2025-11-06 13:51:02');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(6, 3, 9, 1, 499.00),
(7, 3, 8, 1, 19.99),
(8, 3, 7, 1, 45.00),
(9, 3, 6, 1, 25.00),
(10, 3, 5, 1, 150.00),
(11, 3, 4, 2, 59.50),
(12, 3, 3, 1, 99.99),
(13, 3, 2, 3, 35.50),
(14, 4, 13, 1, 1299.00),
(15, 5, 10, 1, 42.50),
(16, 5, 13, 2, 1299.00),
(17, 6, 10, 2, 42.50),
(18, 7, 13, 2, 1299.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name_en` varchar(255) NOT NULL,
  `name_kh` varchar(255) NOT NULL,
  `description_en` text NOT NULL,
  `description_kh` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name_en`, `name_kh`, `description_en`, `description_kh`, `price`, `image`, `stock`, `user_id`) VALUES
(1, 'Classic White T-Shirt', 'អាវយឺតពណ៌សបុរាណ', 'A high-quality 100% cotton t-shirt. Perfect for everyday wear.', 'អាវយឺតគុណភាពខ្ពស់ផលិតពីកប្បាស ១០០%។ ល្អឥតខ្ចោះសម្រាប់ស្លៀកពាក់ប្រចាំថ្ងៃ។', 12.00, 'tshirt-white.jpg', 50, 1),
(2, 'Black Denim Jeans', 'ខោខូវប៊យពណ៌ខ្មៅ', 'Stylish and comfortable black denim jeans for any occasion.', 'ខោខូវប៊យពណ៌ខ្មៅទាន់សម័យ និងមានផាសុកភាព សម្រាប់គ្រប់ឱកាស។', 35.50, 'jeans-black.jpg', 30, 1),
(3, 'Leather Smart Watch', 'នាឡិកាវៃឆ្លាតដែលមានខ្សែស្បែក', 'A modern smart watch with a classic leather strap. Tracks fitness and notifications.', 'នាឡិកាវៃឆ្លាតទំនើប ជាមួយខ្សែស្បែកបុរាណ។ អាចតាមដានសុខភាព និងការជូនដំណឹងផ្សេងៗ។', 99.99, 'watch-leather.jpg', 20, 1),
(4, 'Modern Bluetooth Speaker', 'ឧបករណ៍ប្លូធូសសម័យទំនើប', 'A sleek, portable Bluetooth speaker with rich sound and long battery life.', 'ឧបករណ៍ប្លូធូសចល័ត មានរចនាបថសម័យទំនើប ផលិតសំឡេងច្បាស់ និងថ្មអាចប្រើបានយូរ', 59.50, 'speaker-bluetooth.jpg', 40, 1),
(5, 'Ergonomic Office Chair', 'កៅអីការិយាល័យរចនាសម្រាប់សុខភាព', 'Comfortable ergonomic chair designed for long hours of work, with adjustable lumbar support.', 'កៅអីប្រកបដោយសុខភាព សម្រាប់ការងារយូរ មានការគាំទ្រក្រោយដែលអាចប្តូរបាន', 150.00, 'chair-office.jpg', 15, 1),
(6, 'Minimalist Leather Wallet', 'កាបូបស្បែកមីនីម៉ាល់', 'A slim, minimalist wallet made from genuine leather. Holds cards and cash without the bulk.', 'កាបូបស្បែកពិតរចនាបទខ្លី សាមញ្ញ អាចផ្ទុកកាត និងប្រាក់ដោយមិនធ្វើឲ្យធំ។', 25.00, 'wallet-leather.jpg', 60, 1),
(7, 'HD Webcam for Streaming', 'វេបខេម HD សម្រាប់ប្រើស្ទ្រីមមីង', 'High-definition 1080p webcam with a built-in microphone, perfect for video calls and streaming.', 'វេបខេម 1080p មានម៉ាយក្រូហ្វូនក្នុងខ្លួន សម្រាប់វីដេអូខល និងស្ទ្រីមមីងបានល្អ', 45.00, 'webcam-hd.jpg', 25, 1),
(8, 'Stainless Steel Water Bottle', 'ដបទឹកអ៊ីណុក', 'Insulated stainless steel water bottle that keeps your drinks cold for 24 hours or hot for 12 hours.', 'ដបទឹកអ៊ីណុកថែរក្សាសីតុណ្ហភាព អាចរក្សាត្រជាក់បាន ២៤ ម៉ោង ឬក្តៅ ១២ ម៉ោង', 19.99, 'bottle-steel.jpg', 80, 1),
(9, 'Professional Drone Quadcopter', 'ឌ្រូនថតរូបវិជ្ជាជីវៈ', 'A 4K camera drone with a 3-axis gimbal, intelligent flight modes, and a 30-minute flight time.', 'ឌ្រូនកាមេរ៉ា 4K មាន gimbal ៣ អ័ក្ស ជាមួយម៉ូដហោះហើរឆ្លាតវៃ និងអាចហោះបាន ៣០ នាទី', 499.00, 'drone-4k.jpg', 10, 1),
(10, 'Classic Canvas Backpack', 'កាបូបស្ពាយក្រណាត់បុរាណ', 'A durable and stylish canvas backpack with multiple compartments and a laptop sleeve.', 'កាបូបស្ពាយក្រណាត់រឹងមាំ និងទាន់សម័យ មានផ្ទុកច្រើន និងសម្រាប់កុំព្យូទ័រយួរដៃ', 42.50, 'backpack-canvas.jpg', 35, 1),
(13, 'ASUS TUF Gaming', 'ASUS TUF Gaming', 'ASUS TUF Gaming F16 FX608JMR-RV053W Gray-I7-14650HX-16GB-1TB SSD-RTX5060 8G-16\" IPS-Bag-MS-W11H-2Y\r\n\r\n----------------------------\r\n- CPU: Intel Core™ i7 14650HX\r\n- OS: Window 11 Home License\r\n- RAM: 16GB DDR5 5600B\r\n- Storage: SSD 1TB M.2\r\n- Graphic: nVIDIA RTX5060 8GB\r\n- Display: 16\'\' FHD+ IPS 165Hz\r\n- Battery: 4-cell integrated\r\n- Backlit Chiclet with Copilot key\r\n- TUF GAMING Mouse+ Backpack\r\n- Weight: 2.20kg\r\n- 2years+ 1st Perfect Warranty', 'ASUS TUF Gaming F16 FX608JMR-RV053W ពណ៌ប្រផេះ-I7-14650HX-16GB-1TB SSD-RTX5060 8G-16\" IPS-Bag-MS-W11H-2Y\r\n\r\n- CPU: Intel Core™ i7 14650HX\r\n- OS: Window 11 Home License\r\n- RAM: 16GB DDR5 5600B\r\n- Storage: SSD 1TB M.2 -\r\nក្រាហ្វិក៖ nVIDIA RTX5060 8GB\r\n- អេក្រង់៖ 16\'\' FHD+ IPS 165Hz -\r\nថាមពលថ្ម 4-litpi រួមបញ្ចូល ជាមួយ ថ្ម GAMING Mouse+ កាបូបស្ពាយ - ទំងន់: 2.20kg - 2years+ 1st Perfect Warranty', 1299.00, '1762436552_PC1.png', 111, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password`) VALUES
(1, 'Supper Admin', 'supperadmin', '$2y$10$BtysecnvHhWxmfDbFNemsevWTp8D/NiuAbSKOLL6z.x4xKLTF/x/i'),
(2, 'Admin', 'admin', '$2y$10$fpiAoLu795Epbr/DzkMtEeRNChid0/7FXTPVnlvCFq6mxrHLXqm0y');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_product` (`customer_id`,`product_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_customer` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
