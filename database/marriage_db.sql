-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 26, 2025 at 06:54 AM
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
-- Database: `marriage_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `marriage_forms`
--

CREATE TABLE `marriage_forms` (
  `id` int(11) NOT NULL,
  `husband_name` varchar(100) NOT NULL,
  `husband_photo` varchar(50) NOT NULL,
  `husband_religion` varchar(50) NOT NULL,
  `husband_date_of_birth` varchar(50) NOT NULL,
  `husbandSBM` varchar(50) NOT NULL,
  `husband_address` varchar(100) NOT NULL,
  `husband_CN` varchar(50) NOT NULL,
  `wife_name` varchar(100) NOT NULL,
  `wife_photo` varchar(50) NOT NULL,
  `wife_religion` varchar(50) NOT NULL,
  `wife_date_of_birth` varchar(50) NOT NULL,
  `wifeSBM` varchar(50) NOT NULL,
  `wife_address` varchar(100) NOT NULL,
  `wife_CN` varchar(50) NOT NULL,
  `witness_name` varchar(100) NOT NULL,
  `witness_address` varchar(100) NOT NULL,
  `wedding_photo` varchar(50) NOT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `submitted_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `marriage_forms`
--
ALTER TABLE `marriage_forms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `husband_CN` (`husband_CN`),
  ADD UNIQUE KEY `wife_CN` (`wife_CN`),
  ADD KEY `user_marriage_relation` (`submitted_by`);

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
-- AUTO_INCREMENT for table `marriage_forms`
--
ALTER TABLE `marriage_forms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `marriage_forms`
--
ALTER TABLE `marriage_forms`
  ADD CONSTRAINT `user_marriage_relation` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
