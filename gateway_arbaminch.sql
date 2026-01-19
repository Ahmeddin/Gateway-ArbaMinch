-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Jan 19, 2026 at 03:05 PM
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
-- Database: `gateway_arbaminch`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblbooking`
--

CREATE TABLE `tblbooking` (
  `BookingId` int(11) NOT NULL,
  `PackageId` int(11) DEFAULT NULL,
  `UserEmail` varchar(100) DEFAULT NULL,
  `FromDate` varchar(100) DEFAULT NULL,
  `ToDate` varchar(100) DEFAULT NULL,
  `Comment` mediumtext DEFAULT NULL,
  `RegDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(11) DEFAULT 0,
  `CancelledBy` varchar(5) DEFAULT NULL,
  `UpdationDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblbooking`
--

INSERT INTO `tblbooking` (`BookingId`, `PackageId`, `UserEmail`, `FromDate`, `ToDate`, `Comment`, `RegDate`, `status`, `CancelledBy`, `UpdationDate`) VALUES
(1, 1, 'addin@gmail.com', '2026-01-05', '2026-01-07', 'I hope I will see zebras and other animals', '2026-01-02 23:47:34', 1, 'a', '2026-01-02 23:48:54'),
(2, 2, 'ahmeddin@gmail.com', '2026-01-22', '2026-01-23', 'i want to see hippo', '2026-01-19 10:35:57', 0, NULL, '2026-01-19 10:35:57'),
(3, 3, 'ahmeddin@gmail.com', '2026-01-25', '2026-01-26', 'i am excited to see their culture, so i expect more', '2026-01-19 10:40:16', 0, NULL, '2026-01-19 10:40:16');

-- --------------------------------------------------------

--
-- Table structure for table `tblenquiry`
--

CREATE TABLE `tblenquiry` (
  `id` int(11) NOT NULL,
  `FullName` varchar(100) DEFAULT NULL,
  `EmailId` varchar(100) DEFAULT NULL,
  `MobileNumber` varchar(15) DEFAULT NULL,
  `Subject` varchar(100) DEFAULT NULL,
  `Description` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `Status` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblenquiry`
--

INSERT INTO `tblenquiry` (`id`, `FullName`, `EmailId`, `MobileNumber`, `Subject`, `Description`, `PostingDate`, `Status`) VALUES
(1, 'Ahmed Hussen', 'addin@gmail.com', '0987654321', 'is there any travel at 20/1/2026?', 'i want to visit dorze tribe', '2026-01-03 22:47:43', 1),
(2, 'ahmeddin dev', 'ahmeddin@gmail.com', '0987654321', 'is there any travel at 20/1/2026?', 'i just want to visit chencha, tell me if you have this package.', '2026-01-19 10:37:40', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblissues`
--

CREATE TABLE `tblissues` (
  `id` int(11) NOT NULL,
  `UserEmail` varchar(100) DEFAULT NULL,
  `Issue` varchar(100) DEFAULT NULL,
  `Description` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `AdminRemark` mediumtext DEFAULT NULL,
  `AdminremarkDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbltourpackages`
--

CREATE TABLE `tbltourpackages` (
  `PackageId` int(11) NOT NULL,
  `PackageName` varchar(200) DEFAULT NULL,
  `PackageType` varchar(100) DEFAULT NULL,
  `PackageLocation` varchar(100) DEFAULT NULL,
  `PackagePrice` int(11) DEFAULT NULL,
  `PackageFeatures` varchar(255) DEFAULT NULL,
  `PackageDetails` text DEFAULT NULL,
  `PackageImage` varchar(100) DEFAULT NULL,
  `Creationdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbltourpackages`
--

INSERT INTO `tbltourpackages` (`PackageId`, `PackageName`, `PackageType`, `PackageLocation`, `PackagePrice`, `PackageFeatures`, `PackageDetails`, `PackageImage`, `Creationdate`) VALUES
(1, 'Nechisar National Park & Plains Safari', 'Wildlife & Adventure', 'Nechisar National Park', 4500, 'Professional Guide, 4x4 Safari Vehicle, Park Entrance Fees, Bottled Water, Binoculars Rental.', 'Experience the \"Bridge of God\" as you trek through the scenic mountains of Nechisar. Witness the endemic Swayne\'s Hartebeest, zebras, and various bird species on the Nechisar plains. This 6-hour tour offers the best panoramic views of Lake Abaya and Lake Chamo simultaneously.', '1767491482_nech-sar.jpg', '2026-01-04 01:51:22'),
(2, 'Lake Chamo Boat Expedition', 'Nature & Water Sports', 'Lake Chamo, Arba Minch', 3500, 'Motorboat Hire, Life Jackets, Expert Spotter, Photography Session, Hotel Pickup.', 'Take a boat trip on the reddish waters of Lake Chamo to visit the famous \"Crocodile Market.\" See some of the largest Nile crocodiles in Africa, hippos basking in the sun, and a vibrant array of water birds including pelicans and kingfishers. Best scheduled for late afternoon for the best lighting.', '1767491561_chamo-lake.jpg', '2026-01-04 01:52:41'),
(3, 'Dorze Highland Cultural Tour', 'Cultural Heritage', 'Chencha Mountains (Dorze)', 6000, 'Traditional Lunch (Kocho), Local Guide, Weaving Demonstration, Round-trip Transport, Cultural Dance.', 'Travel up into the cool highlands to visit the Dorze people, famous for their tall, bee-hive shaped bamboo houses. Learn how they transform the \"False Banana\" (Enset) into food, watch master weavers create colorful cotton \"Gabi\" cloths, and enjoy traditional Dorze music and honey wine.', '1767607898_dorze-tribe.jpg', '2026-01-05 10:11:38'),
(4, 'The Legendary 40 Springs & Groundwater Forest Expedition', 'Eco-Tourism / Nature Walk', 'Arba Minch Groundwater Forest, Ethiopia', 3000, 'Forest Hike, Natural Spring Tasting, Bird Watching, Professional Guide', 'Experience the namesake of our city with a journey into the lush Arba Minch Groundwater Forest. Your adventure begins at the forest edge, where a professional guide introduces you to this unique ecosystem before leading a trek beneath a dense, year-round green canopy. As you hike, keep an eye out for Colobus monkeys and vibrant endemic birds flitting through the ancient trees. The trail culminates at the legendary \"Forty Springs,\" where pure, cold volcanic water bubbles directly from the earth in dozens of crystal-clear streams. Here, you can taste the refreshing water at its source and enjoy a peaceful mid-day break in a forest clearing for photography and relaxation. For those seeking more, an optional afternoon extension to the famous \"Crocodile Market\" on the shores of Lake Chamo is available to round out your day.', '98f37ff0e2e73cb4_1768607097.jpg', '2026-01-16 23:44:57');

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

CREATE TABLE `tblusers` (
  `id` int(11) NOT NULL,
  `FullName` varchar(100) DEFAULT NULL,
  `MobileNumber` varchar(15) DEFAULT NULL,
  `EmailId` varchar(100) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `RegDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`id`, `FullName`, `MobileNumber`, `EmailId`, `Password`, `role`, `RegDate`) VALUES
(1, 'Ahmed Hussen', '0987654321', 'addin@gmail.com', 'c70933a78ae120308f82ff0ba8e594a2', 'user', '2026-01-02 23:44:30'),
(2, 'Abenezer Tekalign', '0912435687', 'Abenezer@gmail.com', '2eff796974fbbe6d757f70366198f0ab', 'user', '2026-01-03 11:48:38'),
(3, 'Admin', '0987126534', 'admin@gateway.com', 'e6e061838856bf47e1de730719fb2609', 'admin', '2026-01-16 22:38:52'),
(6, 'ahmeddin dev', '0987654321', 'ahmeddin@gmail.com', '1ff83acbf0cd969fa63d99cca974d2b6', 'user', '2026-01-18 00:55:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblbooking`
--
ALTER TABLE `tblbooking`
  ADD PRIMARY KEY (`BookingId`);

--
-- Indexes for table `tblenquiry`
--
ALTER TABLE `tblenquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblissues`
--
ALTER TABLE `tblissues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbltourpackages`
--
ALTER TABLE `tbltourpackages`
  ADD PRIMARY KEY (`PackageId`);

--
-- Indexes for table `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `EmailId` (`EmailId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblbooking`
--
ALTER TABLE `tblbooking`
  MODIFY `BookingId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblenquiry`
--
ALTER TABLE `tblenquiry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblissues`
--
ALTER TABLE `tblissues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbltourpackages`
--
ALTER TABLE `tbltourpackages`
  MODIFY `PackageId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblusers`
--
ALTER TABLE `tblusers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
