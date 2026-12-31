-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2025 at 09:13 AM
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
-- Database: `patriciastyles`
--

-- --------------------------------------------------------

--
-- Table structure for table `prodout`
--

CREATE TABLE `prodout` (
  `userID` int(11) NOT NULL,
  `prodID` int(11) NOT NULL,
  `transactionID` int(10) NOT NULL,
  `reservedDate` date NOT NULL,
  `pickupDate` date NOT NULL,
  `returnDate` date NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prodout`
--

INSERT INTO `prodout` (`userID`, `prodID`, `transactionID`, `reservedDate`, `pickupDate`, `returnDate`, `status`) VALUES
(42, 26, 7, '2025-05-13', '2025-05-14', '2025-05-21', 'reserved'),
(11, 25, 8, '2025-06-02', '2025-06-02', '2025-06-02', 'reserved');

-- --------------------------------------------------------

--
-- Table structure for table `prodpaymentstatus`
--

CREATE TABLE `prodpaymentstatus` (
  `userID` int(10) NOT NULL,
  `prodID` int(10) NOT NULL,
  `paymentStatus` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prodpaymentstatus`
--

INSERT INTO `prodpaymentstatus` (`userID`, `prodID`, `paymentStatus`) VALUES
(11, 25, 'No Payment'),
(42, 26, 'Fully Paid');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `prodID` int(255) NOT NULL,
  `prodInfo` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`prodInfo`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`prodID`, `prodInfo`) VALUES
(25, '{\"ItemName\":\"Dress\",\"ItemPrice\":\"500\",\"ItemSize\":\"M\",\"ItemDescription\":\"A great and beautiful dress for outing and events.\",\"ItemImg\":\"..\\/..\\/cdn\\/img\\/5.7-ISODORA-DRESS-2-2.jpg\",\"ItemTags\":\"dress, stylish\",\"available\":\"1\"}'),
(26, '{\"ItemName\":\"A beautiful street wear\",\"ItemPrice\":\"1000\",\"ItemSize\":\"M\",\"ItemDescription\":\"A streetwear that is visually aesthetic and simple\",\"ItemImg\":\"..\\/..\\/cdn\\/img\\/d2ecf20aca1c4a8eb973a640a486d24021123ugyujkj23ih4hiu1kl2309987trryuweioj21983u2.jpg\",\"ItemTags\":\"street, streetwear, modern\",\"available\":\"1\"}'),
(27, '{\"ItemName\":\"Suit de Palda\",\"ItemPrice\":\"500\",\"ItemSize\":\"L\",\"ItemDescription\":\"Suid-de-Palda is a sophisticated and elegant wear, perfect for formal occasions or upscale events. It features a sleek design with high-quality fabric, offering both comfort and style. The timeless appeal of Suid-de-Palda makes it a versatile addition to any wardrobe.\",\"ItemImg\":\"../../cdn/img/fashion-highlight-men-in-skirts-and-dresses-v0-36pnqsrtbb5c1.jpg\",\"ItemTags\":\"men, dress, chad\",\"available\":\"true\"}'),
(28, '{\"ItemName\":\"Office\",\"ItemPrice\":\"1000\",\"ItemSize\":\"S\",\"ItemDescription\":\"Step into the workplace with confidence and style. Our office wear collection offers a perfect blend of professionalism and modern fashion. From tailored suits to elegant dresses, each piece is designed to make you look sharp and feel comfortable throughout your busy day. Elevate your office wardrobe with our premium selection, available for rent at affordable prices.\",\"ItemImg\":\"..\\/..\\/cdn\\/img\\/images.jpg\",\"ItemTags\":\"office, women, modern\",\"available\":\"true\"}'),
(31, '{\"ItemName\":\"Gothic gown\",\"ItemPrice\":\"50000\",\"ItemSize\":\"L\",\"ItemDescription\":\"Step into a world of mystery and allure with our Gothic Gown collection. Designed with intricate lace details, flowing fabrics, and a touch of dark romance, these gowns are perfect for making a bold statement at any event. Whether it\'s a masquerade ball or a themed party, embrace your inner enchantress and captivate the crowd with timeless elegance.\",\"ItemImg\":\"..\\/..\\/cdn\\/img\\/s-l1200.jpg\",\"ItemTags\":\"gown, gothic, black\",\"available\":\"true\"}'),
(38, '{\"ItemName\":\"Pearlescent Ocean\",\"ItemPrice\":\"100000\",\"ItemSize\":\"M\",\"ItemDescription\":\"l\",\"ItemImg\":\"..\\/..\\/cdn\\/img\\/25S1RO1732196_1999_11asd.jpg\",\"ItemTags\":\"Blue, Dress, Prom\",\"available\":\"true\"}'),
(39, '{\"ItemName\":\"Celeste Tulle Gown\",\"ItemPrice\":\"100000\",\"ItemSize\":\"M\",\"ItemDescription\":\"l\",\"ItemImg\":\"..\\/..\\/cdn\\/img\\/494886846_4125219867696861_958145241734872492_n.jpg\",\"ItemTags\":\"White, Dress\",\"available\":\"true\"}'),
(40, '{\"ItemName\":\"Coral Coast Sundress\",\"ItemPrice\":\"900000\",\"ItemSize\":\"MS\",\"ItemDescription\":\"l\",\"ItemImg\":\"..\\/..\\/cdn\\/img\\/494888334_556995087460153_1151562889569017706_n.jpg\",\"ItemTags\":\"Violet, Dress\",\"available\":\"true\"}'),
(41, '{\"ItemName\":\"Sapphire Whisper\",\"ItemPrice\":\"29000\",\"ItemSize\":\"M\",\"ItemDescription\":\"\",\"ItemImg\":\"..\\/..\\/cdn\\/img\\/500497468_1251359239963292_5251308523426434279_n.jpg\",\"ItemTags\":\"Blue, Dress, Prom\",\"available\":\"true\"}');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userID` int(255) NOT NULL,
  `userFName` varchar(100) NOT NULL,
  `userLName` varchar(80) NOT NULL,
  `userMI` varchar(1) DEFAULT NULL,
  `userEmail` varchar(100) NOT NULL,
  `userPassword` varchar(1000) NOT NULL,
  `userAddress` varchar(100) NOT NULL,
  `userGender` varchar(6) NOT NULL,
  `userPhone` varchar(12) NOT NULL,
  `userType` varchar(6) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userID`, `userFName`, `userLName`, `userMI`, `userEmail`, `userPassword`, `userAddress`, `userGender`, `userPhone`, `userType`) VALUES
(10, 'Gabrel', 'User', 'G', 'gabriel@heaven.com', 'father', 'Heaven', 'Male', '09194316073', 'User'),
(11, 'Julius', 'Nig', 'f', 'that1480devguy@gmail.com', 'admin', 'Test', 'Male', '12345678901', 'admin'),
(36, 'Seller', 'Person', '', 'seller@patriciastyles.com', 'seller', 'home', 'Female', '0', 'seller'),
(39, 'Niljohn', 'Buenafloor', 'G', 'Nj@gmail.com', '', 'Puli nalang to', 'Male', '0', 'WalkIn'),
(40, 'Charlie', 'Lopuezes', 'C', 'Harold@gmail.com', '', 'Yep', 'Male', '0', 'User'),
(41, 'Niljohn', 'Buenafloor', 'R', 'Nj@gmail.com', '', '123 MemoryLane', 'Male', '0', 'WalkIn'),
(42, 'Niljohn', 'Buenafloor', 'G', 'Nj@gmail.com', '', 'Puli nalang to', 'Male', '0', 'WalkIn');

-- --------------------------------------------------------

--
-- Table structure for table `usercart`
--

CREATE TABLE `usercart` (
  `userID` int(11) NOT NULL,
  `cart` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`cart`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usercart`
--

INSERT INTO `usercart` (`userID`, `cart`) VALUES
(11, '[]');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `prodout`
--
ALTER TABLE `prodout`
  ADD PRIMARY KEY (`transactionID`),
  ADD KEY `prodID` (`prodID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `prodpaymentstatus`
--
ALTER TABLE `prodpaymentstatus`
  ADD PRIMARY KEY (`prodID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`prodID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`);

--
-- Indexes for table `usercart`
--
ALTER TABLE `usercart`
  ADD KEY `userID` (`userID`),
  ADD KEY `userID_2` (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `prodout`
--
ALTER TABLE `prodout`
  MODIFY `transactionID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `prodID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `prodout`
--
ALTER TABLE `prodout`
  ADD CONSTRAINT `prodout_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `prodout_ibfk_2` FOREIGN KEY (`prodID`) REFERENCES `products` (`prodID`);

--
-- Constraints for table `prodpaymentstatus`
--
ALTER TABLE `prodpaymentstatus`
  ADD CONSTRAINT `prodpaymentstatus_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `user` (`userID`);

--
-- Constraints for table `usercart`
--
ALTER TABLE `usercart`
  ADD CONSTRAINT `usercart_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `user` (`userID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
