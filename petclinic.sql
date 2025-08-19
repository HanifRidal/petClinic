-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 19, 2025 at 07:37 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `petclinic`
--

-- --------------------------------------------------------

--
-- Table structure for table `doc_210060`
--

CREATE TABLE `doc_210060` (
  `doc_id_210060` int(11) NOT NULL,
  `doc_name_210060` varchar(20) NOT NULL,
  `doc_gender_210060` varchar(20) NOT NULL,
  `doc_age_210060` int(11) NOT NULL,
  `doc_address_210060` varchar(100) NOT NULL,
  `doc_phone_210060` varchar(20) NOT NULL,
  `doc_photo_210060` varchar(255) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `doc_210060`
--

INSERT INTO `doc_210060` (`doc_id_210060`, `doc_name_210060`, `doc_gender_210060`, `doc_age_210060`, `doc_address_210060`, `doc_phone_210060`, `doc_photo_210060`) VALUES
(1, 'Hanif Ridal Warits', 'Male', 20, 'Soreang, Bandung Selatan', '081572452004', '1610459742872.jpg'),
(3, 'Ujang Masud', 'Male', 28, 'Bandung', '08136473333', 'DSC_0024.JPG'),
(5, 'Saripuddin Anwar', 'Male', 32, 'Yogya', '08916718416', 'david.jpg'),
(6, 'Qwerty', 'Female', 32, 'Bandung', '0892361635', '36e76f74-6b9c-410f-b4ed-fa3c4b47e813.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `medical_210060`
--

CREATE TABLE `medical_210060` (
  `mr_id_210060` int(11) NOT NULL,
  `mr_date_210060` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `pet_id_210060` int(11) NOT NULL,
  `doctor_id_210060` int(11) NOT NULL,
  `symptom_210060` varchar(225) NOT NULL,
  `diagnose_210060` varchar(225) NOT NULL,
  `treatment_210060` varchar(225) NOT NULL,
  `cost_210060` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `medical_210060`
--

INSERT INTO `medical_210060` (`mr_id_210060`, `mr_date_210060`, `pet_id_210060`, `doctor_id_210060`, `symptom_210060`, `diagnose_210060`, `treatment_210060`, `cost_210060`) VALUES
(1, '2022-11-22 09:33:43', 2, 3, 'Batuk Pilek', 'Hewan mengidap flu', 'Diberi tolak ukur', 20000),
(2, '2022-11-22 18:13:53', 2, 1, 'Q', 'Q', 'Q', 2),
(3, '2023-03-06 16:25:39', 2, 3, 'qqq', 'qqq', 'qqq', 123);

-- --------------------------------------------------------

--
-- Table structure for table `pet_210060`
--

CREATE TABLE `pet_210060` (
  `pet_id_210060` int(11) NOT NULL,
  `pet_name_210060` varchar(50) NOT NULL,
  `pet_type_210060` varchar(20) NOT NULL,
  `pet_gender_210060` varchar(20) NOT NULL,
  `pet_age_210060` int(11) NOT NULL,
  `pet_owner_210060` varchar(50) NOT NULL,
  `pet_address_210060` varchar(100) NOT NULL,
  `pet_phone_210060` varchar(20) NOT NULL,
  `pet_photo_210060` varchar(255) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pet_210060`
--

INSERT INTO `pet_210060` (`pet_id_210060`, `pet_name_210060`, `pet_type_210060`, `pet_gender_210060`, `pet_age_210060`, `pet_owner_210060`, `pet_address_210060`, `pet_phone_210060`, `pet_photo_210060`) VALUES
(2, 'Mali', 'Cat', 'Female', 4, 'Angel', 'Bandung', '08976433232', 'cat.png'),
(4, 'Joyyy', 'Dog', 'Male', 13, 'Asep', 'Bandung', '0891231212', 'dog.png'),
(5, 'Zozo', 'Bird', 'Male', 3, 'Dudu', 'Yogya', '08982178319', 'bird.png'),
(6, 'Lovy', 'Bird', 'Female', 2, 'Usep', 'Jakarta', '08912319844', 'bird.png'),
(7, 'Rip', 'Reptil', 'Male', 18, 'Mansur', 'Serang', '0828491681', 'retile.png'),
(9, 'Romo', 'Rodent', 'Female', 1, 'Angel', 'Surakarta', '082934234623', 'rodent.png');

-- --------------------------------------------------------

--
-- Table structure for table `user_210060`
--

CREATE TABLE `user_210060` (
  `userid_210060` int(11) NOT NULL,
  `username_210060` varchar(100) NOT NULL,
  `password_210060` varchar(255) NOT NULL,
  `usertype_210060` varchar(10) NOT NULL,
  `fullname_210060` varchar(100) NOT NULL,
  `photo_210060` varchar(225) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_210060`
--

INSERT INTO `user_210060` (`userid_210060`, `username_210060`, `password_210060`, `usertype_210060`, `fullname_210060`, `photo_210060`) VALUES
(1, 'Hanif', '$2y$10$5SeOgVofXPTrzVbhwdv/w.Hd.mP.knLiLfDwgdcGqVJ6aMIoFcGPe', 'Staff', 'Hanif Ridal Warits', 'default.png'),
(5, 'Joy', '$2y$10$mgLLymRw1i.IYysmvaOgLu7nbxGacY59crPEC.Cby827GS/VOmnc6', 'Manager', 'Joy Anggara', 'hanif.jpg'),
(6, 'hanif17', '$2y$10$fekAgaXc3v2ZwIdeHetgjeS9rBiiSwMaAuK6e4cPosyPNwfUbzlJy', 'Staff', 'hanif17', 'default.png'),
(7, '', '$2y$10$24yLf4mCMF9LiHIYI6uheu5JDwUIrCy6gEqqSRb38mV7.w7M5FcZe', 'Staff', '', 'default.png'),
(8, 'a', 'a', 'Manager', 'a', '\r\ndefault.png'),
(9, 'q', 'q', 'Manager', 'q', 'default.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `doc_210060`
--
ALTER TABLE `doc_210060`
  ADD PRIMARY KEY (`doc_id_210060`);

--
-- Indexes for table `medical_210060`
--
ALTER TABLE `medical_210060`
  ADD PRIMARY KEY (`mr_id_210060`),
  ADD KEY `pet_id_210060` (`pet_id_210060`),
  ADD KEY `doctor_id_210060` (`doctor_id_210060`);

--
-- Indexes for table `pet_210060`
--
ALTER TABLE `pet_210060`
  ADD PRIMARY KEY (`pet_id_210060`);

--
-- Indexes for table `user_210060`
--
ALTER TABLE `user_210060`
  ADD PRIMARY KEY (`userid_210060`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `doc_210060`
--
ALTER TABLE `doc_210060`
  MODIFY `doc_id_210060` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `medical_210060`
--
ALTER TABLE `medical_210060`
  MODIFY `mr_id_210060` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pet_210060`
--
ALTER TABLE `pet_210060`
  MODIFY `pet_id_210060` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_210060`
--
ALTER TABLE `user_210060`
  MODIFY `userid_210060` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `medical_210060`
--
ALTER TABLE `medical_210060`
  ADD CONSTRAINT `medical_210060_ibfk_1` FOREIGN KEY (`pet_id_210060`) REFERENCES `pet_210060` (`pet_id_210060`),
  ADD CONSTRAINT `medical_210060_ibfk_2` FOREIGN KEY (`doctor_id_210060`) REFERENCES `doc_210060` (`doc_id_210060`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
