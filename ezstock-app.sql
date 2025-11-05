-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2023 at 08:13 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fypims`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `status`) VALUES
(1, 'Paper', 'active'),
(2, 'Ink', 'active'),
(3, 'Printing Machines', 'active'),
(4, 'Binding Supplies', 'active'),
(5, 'Design Software', 'active'),
(6, 'Printing Services', 'active'),
(13, 'Printers', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_pic` varchar(255) NOT NULL,
  `client_email` varchar(255) DEFAULT NULL,
  `client_contact` varchar(20) DEFAULT NULL,
  `client_address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `client_name`, `client_pic`, `client_email`, `client_contact`, `client_address`) VALUES
(1, 'ABC Company                                        ', 'John Doe  ', 'john.doe@abc.com                                        ', ' 1234567890', '123 Main Street, City A'),
(2, 'XYZ Corporation                    ', 'Jane Smith ', 'jane.smith@xyzcorp.com                    ', ' 9876543210', '456 Oak Avenue, City B'),
(3, 'LMN Enterprises', 'Bob Johnson', 'bob.johnson@lmnenterprises.com', '+1122334455', '789 Pine Road, City C'),
(4, 'PQR Ltd.', 'Alice Brown', 'alice.brown@pqr.com', '+5544332211', '101 Cedar Lane, City D'),
(5, 'DEF Industries', 'Charlie Wilson', 'charlie.wilson@defindustries.com', '+9988776655', '202 Birch Street, City E'),
(6, 'GHI Group', 'Eva White', 'eva.white@ghigroup.com', '+7766554433', '303 Elm Avenue, City F');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `unit` varchar(50) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `description`, `unit`, `unit_price`, `quantity`, `category_id`, `status`) VALUES
(1, 'High-Quality Glossy Paper', 'Premium glossy paper for vibrant prints', 'ream', '20.99', 75, 1, 'active'),
(2, 'CMYK Ink Set', 'High-quality CMYK ink set for accurate color reproduction', 'set', '45.99', 13, 2, 'active'),
(3, 'Digital Printing Press', 'State-of-the-art digital printing machine', 'unit', '15000.00', 84, 3, 'active'),
(4, 'Binding Machine', 'Professional binding machine for booklets and catalogs', 'unit', '500.00', 76, 4, 'active'),
(5, 'Adobe Creative Suite', 'Industry-standard design software', 'license', '599.99', 15, 5, 'active'),
(6, 'Custom Printing Service', 'Custom printing service for various promotional materials', 'job', '1000.00', 20, 6, 'active'),
(32, 'Ink balck', 'For print', 'Carton', '20.00', 200, 3, 'active'),
(33, 'Ink balck', 'black ink', 'Carton', '90.00', 5, 1, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `purchaseorders`
--

CREATE TABLE `purchaseorders` (
  `purchase_id` int(11) NOT NULL,
  `purchase_order_number` varchar(20) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity_purchased` int(11) NOT NULL,
  `expenses_amount` decimal(10,2) DEFAULT NULL,
  `purchase_date` date NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `status` enum('pending','delivered') NOT NULL DEFAULT 'pending',
  `unit_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchaseorders`
--

INSERT INTO `purchaseorders` (`purchase_id`, `purchase_order_number`, `product_id`, `quantity_purchased`, `expenses_amount`, `purchase_date`, `supplier_id`, `status`, `unit_price`) VALUES
(45, '67505768', 1, 70, '1469.30', '2023-11-17', 7, 'delivered', '20.99'),
(53, '71694671', 2, 500, '22995.00', '2023-11-13', 9, 'pending', '45.99'),
(54, '92284834', 2, 40, '1839.60', '2023-11-10', 7, 'delivered', '45.99'),
(55, '06992143', 2, 40, '1839.60', '2023-11-09', 7, 'delivered', '45.99'),
(56, '77885127', 2, 10, '459.90', '2023-11-19', 7, 'delivered', '45.99');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity_sold` int(11) NOT NULL,
  `sale_date` date NOT NULL,
  `client_id` int(11) NOT NULL,
  `status` enum('pending','sold') NOT NULL DEFAULT 'pending',
  `unit_price` decimal(10,2) DEFAULT NULL,
  `sales_amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sale_id`, `product_id`, `quantity_sold`, `sale_date`, `client_id`, `status`, `unit_price`, `sales_amount`) VALUES
(26, 3, 55, '2023-11-17', 3, 'pending', '15000.00', '825000.00'),
(31, 2, 40, '2023-11-09', 4, 'sold', '45.99', '1839.60'),
(32, 2, 40, '2023-11-09', 1, 'sold', '45.99', '1839.60'),
(33, 2, 10, '2023-11-06', 1, 'pending', '45.99', '459.90');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `contact_info` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `supplier_address` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `supplier_name`, `contact_info`, `status`, `supplier_address`, `category_id`) VALUES
(7, 'Paper Supplier Ltd                                                                                                                                                                                                                                             ', 'info@papersupplier.com                 ', 'active', '123 Main Street                                                                                                                                                                                                                                                ', 1),
(8, 'Ink World', 'sales@inkworld.com', 'active', '456 Oak Avenue', 2),
(9, 'Printer Machines Inc', 'support@printers.com', 'active', '789 Maple Lane', 3),
(10, 'Binding Solutions', 'contact@bindingsolutions.com', 'active', '101 Pine Road', 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `users_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `pwd` varchar(255) NOT NULL,
  `user_type` enum('admin','member') NOT NULL DEFAULT 'member',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`users_id`, `username`, `pwd`, `user_type`, `status`) VALUES
(1, 'JpeX', '$2y$10$ftVUGIwqkk5O/p4qf7ZcneX6dZfzN4JA0zCs10bIiWfNyeXumxNZi', 'admin', 'active'),
(2, 'Jason', '$2y$10$K.U5D91Czg5o1NhEwbYWtun/YxwUZEK8ssvVN8Gmwq1F6svhpUwIG', 'member', 'active'),
(4, 'nana01', '$2y$10$hZySBXflBnjojxrg7lncKeHStphtbcQMKHKAckkrScbXtqiP/OIJK', 'member', 'active'),
(5, 'nat', '$2y$10$hBiDuP028OyIAjoiH8t9leq.nHQIP9DZeeI1rKs.ScQ.inkHv6VR.', 'member', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `purchaseorders`
--
ALTER TABLE `purchaseorders`
  ADD PRIMARY KEY (`purchase_id`),
  ADD KEY `purchaseorders_ibfk_2` (`supplier_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `fk_client_id` (`client_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`users_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `purchaseorders`
--
ALTER TABLE `purchaseorders`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `users_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `purchaseorders`
--
ALTER TABLE `purchaseorders`
  ADD CONSTRAINT `purchaseorders_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `purchaseorders_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`),
  ADD CONSTRAINT `purchaseorders_ibfk_3` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `purchaseorders_ibfk_4` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_client_id` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`),
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD CONSTRAINT `suppliers_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
