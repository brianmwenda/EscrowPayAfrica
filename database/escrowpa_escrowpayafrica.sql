-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 04, 2024 at 05:21 PM
-- Server version: 5.7.44
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `escrowpa_escrowpayafrica`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` int(11) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `phone`, `password`, `email`) VALUES
(1, 'Admin', 701017044, '$2y$10$M4kFXNlQJKP8UOClsOTmR.jdUyye1Oy4MwFqiIbtTd5Bg272msSZC', 'escrowdeveloper123@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `bankdetails`
--

CREATE TABLE `bankdetails` (
  `id` int(100) NOT NULL,
  `dates` date NOT NULL,
  `sellername` varchar(100) NOT NULL,
  `item` varchar(100) DEFAULT NULL,
  `sellerPhone` int(11) NOT NULL,
  `payment_method` varchar(100) NOT NULL,
  `mpesa_no` varchar(20) DEFAULT NULL,
  `mpesa_uname` varchar(255) DEFAULT NULL,
  `bank_no` varchar(20) DEFAULT NULL,
  `bank_uname` varchar(255) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `paid` varchar(100) DEFAULT NULL,
  `otp` varchar(11) DEFAULT NULL,
  `otp_verified` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `item` varchar(200) NOT NULL,
  `delivery_pin` varchar(100) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `payment_method` varchar(100) NOT NULL,
  `verification_code` varchar(100) NOT NULL,
  `bankname` varchar(11) DEFAULT NULL,
  `paydate` date NOT NULL,
  `confirmed` varchar(100) DEFAULT NULL,
  `goods_delivered` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `dateoftransaction` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `activity` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `item` varchar(100) NOT NULL,
  `amount` int(11) NOT NULL,
  `fees` int(11) NOT NULL,
  `paidby` varchar(100) NOT NULL,
  `deliveryCharges` varchar(100) NOT NULL,
  `termsAndConditions` varchar(500) NOT NULL,
  `dueDate` date NOT NULL,
  `sellerName` varchar(100) NOT NULL,
  `sellerPhoneNumber` int(11) NOT NULL,
  `sellerCountry` varchar(100) NOT NULL,
  `totalcharges` int(11) NOT NULL,
  `accepted` varchar(100) DEFAULT NULL,
  `block` varchar(11) DEFAULT NULL,
  `goodpaid` varchar(11) DEFAULT NULL,
  `declined` varchar(11) DEFAULT NULL,
  `completed` varchar(100) DEFAULT NULL,
  `buyerPhoneNumber` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `dateoftransaction`, `activity`, `category`, `item`, `amount`, `fees`, `paidby`, `deliveryCharges`, `termsAndConditions`, `dueDate`, `sellerName`, `sellerPhoneNumber`, `sellerCountry`, `totalcharges`, `accepted`, `block`, `goodpaid`, `declined`, `completed`, `buyerPhoneNumber`) VALUES
(371, '2024-01-03 00:00:00', 'buying', 'general-goods', 'tokens', 10000, 550, 'Victor GItonga', 'as agreed on', 'To be released, once we verify the tokens are working. ', '2024-01-30', 'hassan murimi', 714168497, 'kenya', 10550, 'yes', 'yes', NULL, NULL, 'no', 798637915);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` int(11) NOT NULL,
  `password` varchar(100) NOT NULL,
  `reset_token` varchar(200) DEFAULT NULL,
  `otp` int(11) DEFAULT NULL,
  `otp_verified` tinyint(1) DEFAULT '0',
  `addbankotpverified` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `name`, `phone`, `password`, `reset_token`, `otp`, `otp_verified`, `addbankotpverified`) VALUES
(81, 'ndumbabrian425@gmail.com', 'Brian', 706911425, '$2y$10$PC3jOJmF6FPBNY1q9SfGueORIGIWY7iS4kVrk3Lg0WAuwsLEN2BZy', NULL, 250806, 1, 0),
(82, 'benndwiga@gmail.com', 'Ben01', 701017044, '$2y$10$9GyS7jaU2Yv6RZjSJ/M3K.DcwHm/qboBxEbid7rGFBQcgagl7teHi', NULL, 739788, 1, 1),
(83, 'benjandwgs@gmail.com', 'Ben02', 702396416, '$2y$10$.ckHkAnCkHbpWFtcEgJIxO3a5qviKa2rGdBlEENyU1QefphzF2JVm', NULL, 701969, 1, 1),
(84, 'brianmwe425@gmail.com', 'Brian2', 765003334, '$2y$10$L3NPoRXQrGzDxOrYUIqcwe.iTdxqsmEfIsBbgB9uy6K6v8I8bPsZq', NULL, 100541, 1, 1),
(85, 'bndwiga@bccmadvisors.com', 'Ben47', 747017044, '$2y$10$t23UKw8F76UlnZsGPRHzvexrNy.RnUEdMsXER.ufS91O2VuQTmzdW', NULL, 561385, 0, 0),
(86, 'hassanmurimi001@gmail.com', 'linus kariuki', 714168497, '$2y$10$I5Oe2ypctz0EkgRTr0TYcegWTq1fPDSc1MU8C584c33Ln6YJ/SHDm', NULL, 954698, 1, 0),
(87, 'vikigitonga11@gmail.com', 'Victor GItonga', 798637915, '$2y$10$9wHWbivVAOozt6umA4ltMe6lE4YBv6oywuPzpwLYuTJFebvoOAk/m', NULL, 408786, 1, 0),
(88, 'denometrix@gmail.com', 'Dennis Ngari', 701939091, '$2y$10$Ic9xs65EmQHOqrjzS/byFusNKBf1Z.hJF64faAile8CJhY3jEMrGq', NULL, 996619, 1, 0),
(89, 'nikitaivine@yahoo.com', 'Nikita Ivine', 547157028, '$2y$10$UEjYxfJvV1XwlEbzvCyhwOZl69J6CrxIQgPW690Xd1/cpiXHOZ0SK', NULL, 973046, 0, 0),
(90, 'niki@yahoo.com', 'Nikita Ivine', 779784641, '$2y$10$toQ9sJ3y.p./xCp7.pZheuKvpUFZXfoRx1YR1nGONBn4BuJIkX/5i', NULL, 425554, 0, 0),
(91, 'krispinekyalo@gmail.com', 'krispine', 771480873, '$2y$10$pxeay1MWhFRk3mIBvTRjTOCmo.9jDRakE0WCmCi7H1LERwDKVFy3W', NULL, 962129, 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bankdetails`
--
ALTER TABLE `bankdetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bankdetails`
--
ALTER TABLE `bankdetails`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=198;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=388;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
