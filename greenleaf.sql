-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 06:35 AM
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
-- Database: `greenleaf`
--

-- --------------------------------------------------------

--
-- Table structure for table `plants`
--

CREATE TABLE `plants` (
  `id` int(11) NOT NULL,
  `plant_name` varchar(100) NOT NULL,
  `botanical_name` varchar(150) NOT NULL,
  `plant_category` varchar(100) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `available_quantity` int(11) NOT NULL,
  `sunlight_requirement` varchar(100) NOT NULL,
  `watering_frequency` varchar(100) NOT NULL,
  `supplier_email` varchar(100) NOT NULL,
  `added_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plants`
--

INSERT INTO `plants` (`id`, `plant_name`, `botanical_name`, `plant_category`, `selling_price`, `available_quantity`, `sunlight_requirement`, `watering_frequency`, `supplier_email`, `added_date`) VALUES
(1, 'Snake Plant', 'Dracaena trifasciata', 'Indoor', 299.00, 40, 'Low to Indirect', 'Every 10-14 days', 'greenroot@nursery.com', '2026-12-20'),
(2, 'Rose', 'Rosa indica', 'Flowering', 180.00, 25, 'Full Sun', 'Daily', 'flora@nursery.com', '2026-12-20'),
(3, 'Areca Palm', 'Dypsis lutescens', 'Outdoor', 550.00, 15, 'Bright Indirect to Sun', 'Twice a week', 'palmhub@nursery.com', '2026-12-20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `account_type` enum('Customer','Staff') NOT NULL,
  `preferred_contact` enum('Email','Phone','SMS') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `dob`, `address`, `city`, `account_type`, `preferred_contact`) VALUES
(1, 'x', 'a@gmail.com', '$2y$10$JT6CxZDdTZ7VHEGt4iawgud7fPKDo3atbBwTczw4/kNqCj6t/0L.a', '1234567890', '2026-12-20', 'address', 'city', 'Customer', 'Email'),
(2, 'a', 'b@gmail.com', '$2y$10$XWL19D7h3h/FUxXdPaQNqeijlrmtcE5KmgTDKylycHKTcgPjIrgpO', '1234567890', '2026-12-20', 'address', 'city', 'Customer', 'Phone'),
(3, 'a', 'c@gmail.com', '$2y$10$5tTlDVLOMO08LwoYwq95BeliqcMS1P1uKZUIQA3PtRPUlldoaNcxS', '1234567890', '2026-12-20', 'address', 'city', 'Customer', 'Phone'),
(4, 'qa', 'ab@gmail.com', '$2y$10$ghhzALp.6JfncB6DA/kcpuNHjPYwEHs6AwXJBHgqUViY0fqgoSxSC', '1234567890', '2026-12-20', 'address', 'city', 'Customer', 'Email'),
(5, 'abc', 'abc@gamil.com', '$2y$10$lMZMzpV9ruF/Ieo9m2/OBeQtKPz/lS/Q6FXCP.CzFj3fx9Ih5Sbr2', '1234567890', '2026-12-20', 'ad', 'city', 'Customer', 'Phone');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `plants`
--
ALTER TABLE `plants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
