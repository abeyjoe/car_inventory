-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 08, 2025 at 03:26 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `car_id` int(11) NOT NULL,
  `make` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `year` int(11) NOT NULL,
  `vin` varchar(17) NOT NULL,
  `color` varchar(30) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `status` enum('In Stock','Sold','On Hold','In Transit') DEFAULT 'In Stock',
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `added_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`car_id`, `make`, `model`, `year`, `vin`, `color`, `price`, `quantity`, `status`, `image`, `description`, `added_date`) VALUES
(1, 'Toyota', 'Camry', 2022, '1HGCM82633A123456', 'Silver', 25999.99, 3, 'In Stock', 'uploads/68b99a430e22f_1756994115.jpg', 'Well-maintained sedan with excellent fuel economy', '2025-09-04 13:20:23'),
(2, 'Honda', 'CR-V', 2021, '2HKRW2H54MH123789', 'Blue', 27500.00, 2, 'In Stock', 'uploads/68b99b01555f0_1756994305.jpg', 'Popular compact SUV with advanced safety features', '2025-09-04 13:20:23'),
(3, 'Ford', 'Mustang', 2023, '1FA6P8CF8M5123456', 'Red', 45000.00, 1, 'Sold', 'uploads/68b99b5617f89_1756994390.JPG', 'Powerful sports car with premium features', '2025-09-04 13:20:23'),
(4, 'BMW', '3 Series', 2022, 'WBA5R7C54MK123456', 'Black', 42999.99, 2, 'In Stock', 'uploads/68b99bef4b75b_1756994543.JPG', 'Luxury sedan with premium interior', '2025-09-04 13:20:23'),
(5, 'Tesla', 'Model 3', 2023, '5YJ3E1EA8PF123456', 'White', 52990.00, 1, 'In Stock', 'uploads/68b99c7993ae5_1756994681.jpg', 'All-electric vehicle with autopilot capability', '2025-09-04 13:20:23'),
(6, 'Chevrolet', 'Silverado', 2022, '3GCUDED21MG123456', 'Gray', 39999.99, 2, 'In Stock', 'uploads/68b99caae745c_1756994730.jpg', 'Full-size pickup truck with towing package', '2025-09-04 13:20:23'),
(7, 'Volkswagen', 'Golf', 2021, 'WVWAA7AU6MW123456', 'Green', 23500.00, 1, 'In Stock', 'uploads/68b99d01d0680_1756994817.jpg', 'Compact hatchback with great handling', '2025-09-04 13:20:23'),
(8, 'Hyundai', 'Tucson', 2023, 'KM8J3CA46PU123456', 'Pearl White', 29999.99, 3, 'In Stock', 'uploads/68b99d55a86de_1756994901.jpg', 'Modern compact SUV with hybrid option', '2025-09-04 13:20:23'),
(9, 'Mercedes-Benz', 'C-Class', 2022, 'WDDWF8FB1MR123456', 'Silver', 47500.00, 1, 'In Stock', 'uploads/68b9a18245a1a_1756995970.jpg', 'Premium luxury sedan with latest tech', '2025-09-04 13:20:23'),
(10, 'Audi', 'Q5', 2023, 'WA1BNAFY8P2123456', 'Gray', 49999.99, 2, 'Sold', 'uploads/68b9a1d2a06f8_1756996050.jpg', 'Luxury compact SUV with Quattro AWD', '2025-09-04 13:20:23');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `created_at`) VALUES
(1, 'John', 'Doe', 'john.doe@email.com', '555-0101', '123 Main St, Anytown, ST 12345', '2025-09-04 13:20:23'),
(2, 'Jane', 'Smith', 'jane.smith@email.com', '555-0102', '456 Oak Ave, Somewhere, ST 12346', '2025-09-04 13:20:23'),
(3, 'Robert', 'Johnson', 'robert.j@email.com', '555-0103', '789 Pine Rd, Elsewhere, ST 12347', '2025-09-04 13:20:23');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_logs`
--

CREATE TABLE `inventory_logs` (
  `log_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `log_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_logs`
--

INSERT INTO `inventory_logs` (`log_id`, `car_id`, `user_id`, `action`, `old_status`, `new_status`, `notes`, `log_date`) VALUES
(1, 1, 2, 'Updated', 'In Stock', 'In Stock', 'Car details updated', '2025-09-04 13:55:15'),
(2, 2, 2, 'Updated', 'In Stock', 'In Stock', 'Car details updated', '2025-09-04 13:58:25'),
(3, 3, 2, 'Updated', 'Sold', 'Sold', 'Car details updated', '2025-09-04 13:59:50'),
(4, 4, 2, 'Updated', 'In Stock', 'In Stock', 'Car details updated', '2025-09-04 14:02:23'),
(5, 5, 2, 'Updated', 'In Stock', 'In Stock', 'Car details updated', '2025-09-04 14:04:41'),
(6, 6, 2, 'Updated', 'In Stock', 'In Stock', 'Car details updated', '2025-09-04 14:05:30'),
(7, 7, 2, 'Updated', 'In Stock', 'In Stock', 'Car details updated', '2025-09-04 14:06:57'),
(8, 8, 2, 'Updated', 'In Stock', 'In Stock', 'Car details updated', '2025-09-04 14:08:21'),
(9, 9, 1, 'Updated', 'In Stock', 'In Stock', 'Car details updated', '2025-09-04 14:26:10'),
(10, 10, 1, 'Updated', 'Sold', 'Sold', 'Car details updated', '2025-09-04 14:27:30'),
(11, 3, 1, 'Updated', 'Sold', 'Sold', 'Car details updated', '2025-09-04 14:40:34'),
(12, 3, 1, 'Updated', 'Sold', 'Sold', 'Car details updated', '2025-09-04 14:40:50');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sale_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `sale_price` decimal(10,2) NOT NULL,
  `sale_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` enum('Cash','Credit Card','Bank Transfer','Other') NOT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sale_id`, `car_id`, `customer_id`, `sale_price`, `sale_date`, `payment_method`, `notes`) VALUES
(1, 1, 1, 24500.00, '2025-09-04 13:20:23', 'Credit Card', 'First-time buyer discount applied'),
(2, 3, 2, 43000.00, '2025-09-04 13:20:23', 'Bank Transfer', 'Extended warranty purchased'),
(3, 5, 3, 51500.00, '2025-09-04 13:20:23', 'Bank Transfer', 'Trade-in deal'),
(4, 10, 1, 49999.99, '2025-09-04 13:28:18', 'Bank Transfer', 'Car Sold'),
(5, 3, 3, 45000.00, '2025-09-04 13:29:00', 'Cash', 'Sold out');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2025-09-04 13:20:23'),
(2, 'manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', '2025-09-04 13:20:23'),
(3, 'user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '2025-09-04 13:20:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`car_id`),
  ADD UNIQUE KEY `vin` (`vin`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `car_id` (`car_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `car_id` (`car_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `car_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD CONSTRAINT `inventory_logs_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`),
  ADD CONSTRAINT `inventory_logs_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`),
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
