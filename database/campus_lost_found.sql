-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 26, 2026 at 12:58 AM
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
(4, NULL, 1, 1, 'has my fingerprint (smiles)', 'approved', '2026-06-08 11:23:04'),
(6, NULL, 1, 2, 'Fingerprint on Tab Key matches mine.', 'rejected', '2026-06-08 12:40:41'),
(7, NULL, 5, 1, '...', 'rejected', '2026-06-08 20:14:52'),
(8, NULL, 4, 1, '///', 'approved', '2026-06-08 20:15:14'),
(9, NULL, 1, 2, '...', 'rejected', '2026-06-08 23:11:35'),
(11, NULL, 8, 2, '...', 'rejected', '2026-06-09 02:02:42'),
(12, NULL, 6, 7, 'i just know', 'rejected', '2026-06-21 22:15:39'),
(15, NULL, 14, 2, 'I KNOW', 'approved', '2026-06-25 18:59:25'),
(16, NULL, 14, 2, '...', 'rejected', '2026-06-25 19:00:29');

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
(1, 1, 1, 'typewriter', 'vintage but slightly modernised', 'MPF', '2026-06-07', '1780875970_THISBL~1.JPE', 'claimed', '2026-06-07 23:46:10'),
(3, 2, 4, 'Laptop case', 'canvas fabric; empty; GREEN & ORANGE STRAPS\r\n', 'C208', '2026-05-31', '1780948786_Tumi T Tech Civilian - Laptop Case.jpeg', '', '2026-06-08 19:59:46'),
(4, 2, 1, 'Solar charger', 'new; resembles a briefcase; portable', 'E 111', '2026-06-04', '1780948949_Multi-Function Solar Charger.jpeg', '', '2026-06-08 20:02:29'),
(5, 2, 2, 'Geometry ruler case', 'think of geometry; transparent colourless + transparent blue ', 'SICT Lab 2', '2026-06-05', '1780949291_Multi-Functional Geometric Ruler.jpeg', 'claimed', '2026-06-08 20:08:11'),
(6, 2, 2, 'Diary', 'canvas coated cover with spiral binding', 'ST6', '2026-04-29', '1780950578_Whatever your future plans, Aryla Diary is with you😍🤗.jpeg', 'found', '2026-06-08 20:29:38'),
(8, 1, 2, 'Geometric cutting tools', 'all yellow ', 'ST5', '2026-06-03', '1780951647_OLFA - Wikipedia.jpeg', 'claimed', '2026-06-08 20:47:27'),
(10, 8, 1, 'Wristwatch', 'metallic with a dotted grid-like interceptional display', 'K209', '2026-06-09', '1782255687_download.jpeg', 'found', '2026-06-23 23:01:27'),
(11, 8, 1, 'Wristwatch', 'metallic with a dotted grid-like interceptional display', 'K209', '2026-06-09', '1782255690_download.jpeg', 'found', '2026-06-23 23:01:30'),
(12, 8, 1, 'Wristwatch', 'metallic with a dotted grid-like interceptional display', 'K209', '2026-06-09', '1782255694_download.jpeg', 'found', '2026-06-23 23:01:34'),
(14, 8, 1, 'Wristwatch', 'metallic with a dotted grid-like interceptional display', 'K209', '2026-06-09', '1782255699_download.jpeg', 'claimed', '2026-06-23 23:01:39'),
(16, 8, 1, 'Wristwatch', 'metallic with a dotted grid-like interceptional display', 'K209', '2026-06-09', '1782255703_download.jpeg', 'found', '2026-06-23 23:01:43'),
(17, 8, 1, 'Wristwatch', 'metallic with a dotted grid-like interceptional display', 'K209', '2026-06-09', '1782255704_download.jpeg', 'found', '2026-06-23 23:01:44'),
(20, 8, 1, 'Wristwatch', 'metallic with a dotted grid-like interceptional display', 'K209', '2026-06-09', '1782255707_download.jpeg', 'found', '2026-06-23 23:01:47'),
(21, 8, 1, 'Wristwatch', 'metallic with a dotted grid-like interceptional display', 'K209', '2026-06-09', '1782255709_download.jpeg', 'found', '2026-06-23 23:01:49');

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
(15, 1, 1, 'tactical flask', 'army green; metallic with plastic outing except the top', 'E 111', '2026-06-04', '1780870536_download (4).jpeg', 'lost', '2026-06-07 22:15:36'),
(16, 1, 7, 'tactical rugged flask', 'army green; metallic with plastic outing except the top', 'E 111', '2026-06-04', '1780870551_download (4).jpeg', 'lost', '2026-06-07 22:15:51'),
(17, 1, 4, 'travel back', 'black & new', 'NMH', '2026-06-07', '1780878449_Under Armour CORDURA Range Duffle.jpeg', 'lost', '2026-06-08 00:25:51'),
(18, 2, 7, 'Wooden box', 'Vintage brown; portable size', 'ST4', '2026-06-07', '1780948373_download.jpeg', 'lost', '2026-06-08 19:52:53'),
(19, 2, 5, 'Wallet', 'leather + metal', 'SNR Building outside', '2026-06-02', '1780948463_M1 Maverick Wallets.jpeg', 'lost', '2026-06-08 19:54:23'),
(20, 2, 5, 'File folder', 'Thick; black; opens with zip; empty', 'SBE outside the main offices', '2026-06-03', '1780948542_CHAMPIONS Expanding File Folder w _ Mesh Bag,13 Pocket Accordion File Folder Document Organizer Expandable Zip File Folder w _ Zipper Closure _ Sticky Label.jpeg', 'lost', '2026-06-08 19:55:42'),
(22, 1, 1, 'Portable printer', 'black & rectangular/tab-like', 'ST1', '2026-06-01', '1780949988_videoframe_618.png', 'lost', '2026-06-08 20:19:48'),
(23, 2, 2, 'Diary', 'black; with network error print', 'K 209', '2026-06-02', '1780951260_download.jpeg', 'lost', '2026-06-08 20:41:00'),
(24, 1, 1, 'MSamsung mini thermal printer', 'black with brand name on top; small & portable', 'ST2', '2026-06-02', '1780951495_Hp sprocket portable printer.jpeg', 'lost', '2026-06-08 20:44:55'),
(25, 2, 1, 'Wristwatch', 'Skeleton wristwatch', 'C208', '2026-06-16', '1782252157_download (2).jpeg', 'lost', '2026-06-23 22:02:37'),
(28, 8, 1, 'Wristwatch', 'Square; alphabetical natural language display', 'C208', '2026-06-22', '1782255538_Such a neat gadget!.jpeg', 'lost', '2026-06-23 22:58:58'),
(32, 8, 1, 'Wristwatch', 'Square; alphabetical natural language display', 'C208', '2026-06-22', '1782255550_Such a neat gadget!.jpeg', 'lost', '2026-06-23 22:59:10'),
(33, 8, 1, 'Wristwatch', 'Square; alphabetical natural language display', 'C208', '2026-06-22', '1782255558_Such a neat gadget!.jpeg', 'lost', '2026-06-23 22:59:18'),
(34, 8, 1, 'Wristwatch', 'Square; alphabetical natural language display', 'C208', '2026-06-22', '1782255561_Such a neat gadget!.jpeg', 'lost', '2026-06-23 22:59:21');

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
(3, 'Super Admin', 'superadmin@gmail.com', '$2y$10$2fYpYOFUVdtv4uivOA/89.Gw/xiASxmDYZdJzMOVjTmfhqElQFB6a', 'super_admin', '2026-06-16 13:57:16'),
(4, 'Milan', 'milan@gmail.com', '$2y$10$gceCmMZjpUkQ3w/wXEdT1e2/F8tHaBBSqn7EU9VOS7ENVkWv/Bc.u', 'admin', '2026-06-19 17:11:30'),
(5, 'Roman', 'roman@gmail.com', '$2y$10$QztigPqM4z7jVZkRqQOoSuhBRPceVx9F2ZpGFxzghCCva8zT40Wdm', 'admin', '2026-06-21 21:45:48'),
(6, 'Dean', 'dean@gmail.com', '$2y$10$xi0sV9UEyQIXCAHuYq0EqupNjjl7nVce9L48qopRIshhBL.h5HNpi', 'student', '2026-06-21 21:52:19'),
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
  MODIFY `claim_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `found_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `lost_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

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
