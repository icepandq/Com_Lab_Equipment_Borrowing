-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 30, 2026 at 07:26 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lab_borrowing`
--

-- --------------------------------------------------------

--
-- Table structure for table `borrow_requests`
--

CREATE TABLE `borrow_requests` (
  `id` int NOT NULL,
  `student_id` varchar(20) DEFAULT NULL,
  `equipment` varchar(100) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `borrow_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `borrow_requests`
--

INSERT INTO `borrow_requests` (`id`, `student_id`, `equipment`, `quantity`, `borrow_date`) VALUES
(1, '2024-1-06431', 'Basketball', 1, '2026-11-07'),
(2, '2024-1-06521', 'Sword', 2, '2026-11-01'),
(3, '2024-1-06431', 'HDMI Cable', 1, '2026-11-10'),
(4, '2024-1-06431', 'Spine Board', 4, '2025-06-06'),
(5, '2024-1-06431', 'Grenade', 4, '2004-06-06'),
(6, '2024-1-06431', 'Cement Block', 67, '2004-06-06'),
(7, '2024-1-06431', 'Leopard 2A6', 1, '2011-06-06'),
(8, '2024-1-06431', 'Flashbang', 7, '2026-05-06'),
(9, '2024-1-06431', 'Slippers', 101, '2026-06-06'),
(10, '2024-1-06179', 'Bazooka', 2, '1845-12-25'),
(11, '2024-1-06179', 'youre mom', 1, '2100-11-11'),
(12, '2024-1-06431', 'Katana', 1, '2026-06-06'),
(13, '2024-1-06431', 'IMONG MAMA', 1, '2100-10-11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
