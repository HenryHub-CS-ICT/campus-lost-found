-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2026 at 12:29 PM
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
-- Database: `campus_lost_found`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(7, 'Accessories'),
(14, 'Arts'),
(4, 'Bags'),
(2, 'Books'),
(3, 'Clothing'),
(1, 'Electronics'),
(12, 'Equipment'),
(6, 'Keys & Security'),
(9, 'Miscellaneous'),
(11, 'Perishables'),
(5, 'Stationery'),
(16, 'Tactical'),
(13, 'Technical'),
(15, 'Travel'),
(10, 'Uncategorised'),
(8, 'Valuables');

-- --------------------------------------------------------

--
-- Table structure for table `claims`
--

CREATE TABLE `claims` (
  `claim_id` int(11) NOT NULL,
  `lost_id` int(11) DEFAULT NULL,
  `found_id` int(11) NOT NULL,
  `claimant_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `claims`
--

INSERT INTO `claims` (`claim_id`, `lost_id`, `found_id`, `claimant_id`, `message`, `status`, `created_at`) VALUES
(7, NULL, 5, 1, '...', 'rejected', '2026-06-08 20:14:52'),
(11, NULL, 8, 2, '...', 'rejected', '2026-06-09 02:02:42'),
(12, NULL, 6, 7, 'i just know', 'rejected', '2026-06-21 22:15:39'),
(21, NULL, 6, 8, 'i know my diya', 'approved', '2026-07-02 11:58:38'),
(23, NULL, 3, 8, 'mine was also new', 'approved', '2026-07-02 12:01:21'),
(25, NULL, 5, 7, 'I know it very well', 'pending', '2026-08-06 15:04:01');

-- --------------------------------------------------------

--
-- Table structure for table `found_items`
--

CREATE TABLE `found_items` (
  `found_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `date_found` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('found','claimed') DEFAULT 'found',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `found_items`
--

INSERT INTO `found_items` (`found_id`, `user_id`, `category_id`, `title`, `description`, `location`, `date_found`, `image`, `status`, `created_at`) VALUES
(3, 2, 4, 'Laptop case', 'canvas fabric; empty; GREEN & ORANGE STRAPS\r\n', 'C208', '2026-05-31', '1780948786_Tumi T Tech Civilian - Laptop Case.jpeg', 'claimed', '2026-06-08 19:59:46'),
(5, 2, 2, 'Geometry ruler case', 'think of geometry; transparent colourless + transparent blue ', 'SICT Lab 2', '2026-06-05', '1780949291_Multi-Functional Geometric Ruler.jpeg', 'found', '2026-06-08 20:08:11'),
(6, 2, 2, 'Diary', 'canvas coated cover with spiral binding', 'ST6', '2026-04-29', '1780950578_Whatever your future plans, Aryla Diary is with you😍🤗.jpeg', 'claimed', '2026-06-08 20:29:38'),
(8, 1, 2, 'Geometric cutting tools', 'all yellow ', 'ST5', '2026-06-03', '1780951647_OLFA - Wikipedia.jpeg', 'claimed', '2026-06-08 20:47:27');

-- --------------------------------------------------------

--
-- Table structure for table `lost_items`
--

CREATE TABLE `lost_items` (
  `lost_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `date_lost` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('lost','claimed') DEFAULT 'lost',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lost_items`
--

INSERT INTO `lost_items` (`lost_id`, `user_id`, `category_id`, `title`, `description`, `location`, `date_lost`, `image`, `status`, `created_at`) VALUES
(6, 1, 7, 'iron flask', 'army green; tactical design; has holder', 'E 111', '2026-06-04', '1780865882_download (4).jpeg', 'lost', '2026-06-07 20:58:02'),
(7, 1, 1, 'GETAC Rugged Tablet', 'Rugged Tablet with no casing', 'C301', '2026-06-03', '1780866116_K120.jpeg', 'lost', '2026-06-07 21:01:56'),
(11, 1, 1, 'Dell Latitude Rugged Tablet', 'Rugged Tablet with no additional casing', 'C301', '2026-06-02', '1780868924_Dell Latitude 12 Rugged Tablet Weathers the Worst of Storms.jpeg', 'lost', '2026-06-07 21:48:44'),
(12, 1, 1, 'Portable external keyboard', 'separate foldable keyboard', 'C301', '2026-06-05', '1780869044_download (3).jpeg', 'lost', '2026-06-07 21:50:44'),
(17, 1, 4, 'travel back', 'black & new', 'NMH', '2026-06-07', '1780878449_Under Armour CORDURA Range Duffle.jpeg', 'lost', '2026-06-08 00:25:51'),
(18, 2, 7, 'Wooden box', 'Vintage brown; portable size', 'ST4', '2026-06-07', '1780948373_download.jpeg', 'lost', '2026-06-08 19:52:53'),
(19, 2, 5, 'Wallet', 'leather + metal', 'SNR Building outside', '2026-06-02', '1780948463_M1 Maverick Wallets.jpeg', 'lost', '2026-06-08 19:54:23'),
(22, 1, 1, 'Portable printer', 'black & rectangular/tab-like', 'ST1', '2026-06-01', '1780949988_videoframe_618.png', 'lost', '2026-06-08 20:19:48'),
(24, 1, 1, 'MSamsung mini thermal printer', 'black with brand name on top; small & portable', 'ST2', '2026-06-02', '1780951495_Hp sprocket portable printer.jpeg', 'lost', '2026-06-08 20:44:55'),
(25, 2, 1, 'Wristwatch', 'Skeleton wristwatch', 'C208', '2026-06-16', '1782252157_download (2).jpeg', 'lost', '2026-06-23 22:02:37'),
(42, 7, 16, 'torch', 'black & heavy; powerful beam', 'K209', '2026-07-27', '1786028509_WUBEN® Flashlights - Official Website _ LED Lighting Solutions.jpeg', 'lost', '2026-08-06 15:01:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','admin','super_admin') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Owen', 'owen@gmail.com', '$2y$10$NS0D0MMOD4x3RM47xUhSFO1Gm1xEYtf7A5b7EqSld8Nlg4HXkHTrm', 'student', '2026-06-07 17:02:51'),
(2, 'Mason', 'mason@gmail.com', '$2y$10$B/VkwIr8Gm6bWSQcHWwtb.hWF2A4B/vnBR2np6m85GhKnN6iNR5gO', 'student', '2026-06-08 12:37:38'),
(3, 'Super Admin', 'superadmin@gmail.com', '$2y$10$Vqcgp2eKodoOgqbZdPx/9OvR4QY1WsEP/7os9J0pUT9x8WwGdhoeO', 'super_admin', '2026-06-16 13:57:16'),
(4, 'Milan', 'milan@gmail.com', '$2y$10$gceCmMZjpUkQ3w/wXEdT1e2/F8tHaBBSqn7EU9VOS7ENVkWv/Bc.u', 'admin', '2026-06-19 17:11:30'),
(5, 'Roman', 'roman@gmail.com', '$2y$10$QztigPqM4z7jVZkRqQOoSuhBRPceVx9F2ZpGFxzghCCva8zT40Wdm', 'student', '2026-06-21 21:45:48'),
(6, 'Dean', 'dean@gmail.com', '$2y$10$xi0sV9UEyQIXCAHuYq0EqupNjjl7nVce9L48qopRIshhBL.h5HNpi', 'admin', '2026-06-21 21:52:19'),
(7, 'Chelsea', 'chelsea@gmail.com', '$2y$10$0wBxXF4v5Lu9UlNUdmLYOuu15WhDWCte2QwXKKBUqFvQQGrknMcKe', 'student', '2026-06-21 21:56:25'),
(8, 'Drea', 'drea@gmail.com', '$2y$10$lvLCVEmwfDYhPLVeYj.dheBiANbtutG6RakW8qyTy5851jkGMeQoi', 'student', '2026-06-21 23:39:50'),
(9, 'Andrea', 'andrea@gmail.com', '$2y$10$SnrobMhJ3uVmE4.PLemX2ec8N0J4X9UAGHnLc9L7sZmWW7aAo2w/S', 'student', '2026-06-22 23:31:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `claims`
--
ALTER TABLE `claims`
  ADD PRIMARY KEY (`claim_id`),
  ADD KEY `fk_claim_lost` (`lost_id`),
  ADD KEY `fk_claim_found` (`found_id`),
  ADD KEY `fk_claim_user` (`claimant_id`);

--
-- Indexes for table `found_items`
--
ALTER TABLE `found_items`
  ADD PRIMARY KEY (`found_id`),
  ADD KEY `fk_found_user` (`user_id`),
  ADD KEY `fk_found_category` (`category_id`);

--
-- Indexes for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD PRIMARY KEY (`lost_id`),
  ADD KEY `fk_lost_user` (`user_id`),
  ADD KEY `fk_lost_category` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `claims`
--
ALTER TABLE `claims`
  MODIFY `claim_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `found_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `lost_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `claims`
--
ALTER TABLE `claims`
  ADD CONSTRAINT `fk_claim_found` FOREIGN KEY (`found_id`) REFERENCES `found_items` (`found_id`),
  ADD CONSTRAINT `fk_claim_lost` FOREIGN KEY (`lost_id`) REFERENCES `lost_items` (`lost_id`),
  ADD CONSTRAINT `fk_claim_user` FOREIGN KEY (`claimant_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `found_items`
--
ALTER TABLE `found_items`
  ADD CONSTRAINT `fk_found_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `fk_found_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD CONSTRAINT `fk_lost_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `fk_lost_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
