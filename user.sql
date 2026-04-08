-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 09, 2026 at 12:48 AM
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
-- Database: `users`
--

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `country_code` varchar(4) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `first_name`, `last_name`, `country_code`, `phone`, `email`, `password`, `created_at`) VALUES
(1, 'Tejendra', 'Purohit', '+91 ', '7424911886', 'tejendrapurohit555@gmail.com', '$argon2i$v=19$m=65536,t=4,p=1$ZWNwM3ZRNkFNQi5mUDI3Zw$zWq36V3rEmHIO74myKbxPrNKB7otBGS16AjxIr+DMHk', '2026-04-08 19:57:05'),
(2, 'bluecity', 'dude', '+91 ', '7424911881', 'tejendrapurohit888@gmail.com', '$argon2i$v=19$m=65536,t=4,p=1$Smh6TG0weGV6ZllyOE10Uw$e0/QjE7EYX02V3LmsC8FmJLOSfWajwCfAFepa3zSbT8', '2026-04-08 20:45:39'),
(3, 'tushar', 'purohit', '+91', '1234567890', 'teja292929@gmail.com', '$argon2i$v=19$m=65536,t=4,p=1$NllGbmczNTZ5akZ0NGlQTA$zOk79KoKb4dS1i4inowIv61qnNbJp8L9O0nL5XiiGK8', '2026-04-08 20:56:57'),
(4, 'teju', 'purohit', '+91', '1234567890', 'teju1@gmail.com', '$argon2i$v=19$m=65536,t=4,p=1$ZFpHeFY1MDI3MmVITUhUbg$l5KmQyy366tE2K4HGHeAncFqTf6Poy8knHGDowAaC88', '2026-04-08 21:09:20'),
(5, 'Tejendra', 'Purohit', '+91 ', '7424911880', 'tejendrapurohit@gmail.com', '$argon2i$v=19$m=65536,t=4,p=1$U1BHOHdYYzBhUC9RVGR0SA$alMqHqwHFo199INPuKaxcVNsaZaJ8SvI1E6YTBvwkyk', '2026-04-08 22:44:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
