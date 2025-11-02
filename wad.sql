-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2024 at 09:39 AM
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
-- Database: `wad`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_submissions`
--

INSERT INTO `contact_submissions` (`id`, `name`, `email`, `message`, `submitted_at`) VALUES
(1, 'Ainkaran', 'aink@gmail.com', 'Good Website', '2024-08-04 12:29:06'),
(2, 'Wasana', 'wasana5@gmail.com', 'this is a very good website', '2024-08-07 18:14:50'),
(3, 'nawanjana nipuni', 'nipuni@gmail.com', 'this is good website for adopt pets.really greatful your work', '2024-08-08 06:10:38'),
(4, 'Riifnas', 'rifnas@gmaii.com', 'this website s wonderful', '2024-08-08 10:43:35');

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `pet_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pet_name` varchar(255) NOT NULL,
  `pet_age` int(11) NOT NULL,
  `vaccinate` enum('yes','no') NOT NULL,
  `trained` enum('yes','no') NOT NULL,
  `category` enum('cat','dog') NOT NULL,
  `breed` varchar(255) NOT NULL,
  `colour` varchar(50) NOT NULL,
  `location` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `available` tinyint(1) NOT NULL,
  `pet_image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`pet_id`, `user_id`, `pet_name`, `pet_age`, `vaccinate`, `trained`, `category`, `breed`, `colour`, `location`, `email`, `phone`, `gender`, `available`, `pet_image`) VALUES
(1, 2, 'Bella', 5, 'no', 'yes', 'dog', 'Labrador', 'Yellow', 'New York', 'owner1@example.com', '123-456-7890', 'Male', 1, 'Images/dog2.jpg'),
(2, 2, 'Max', 6, 'no', 'yes', 'dog', 'German Shepherd', 'Black', 'Los Angeles', 'owner2@example.com', '234-567-8901', 'Male', 0, 'Images/jpg1.png'),
(3, 2, 'Luna', 3, 'yes', 'yes', 'cat', 'Siamese', 'Gray', 'Chicago', 'owner3@example.com', '345-678-9012', '', 0, 'Images/cat2.jpg'),
(4, 3, 'Alex', 4, 'yes', 'yes', 'dog', 'Labrador', 'White', 'Jaffna', 'kamal@gmail.com', '0771234567', 'Female', 0, 'Images/jpg1.png'),
(16, 3, 'Alex', 4, 'yes', 'yes', 'dog', 'Labrador', 'White', 'Badulla', 'manula@gmail.com', '0771234567', 'Female', 1, 'Images/dog2.jpg'),
(26, 11, 'Rex', 2, 'yes', 'yes', 'cat', 'Tomcat', 'white', 'Ja-ela', 'kamal@gmail.com', '0113456786', 'male', 1, 'Images/cat-pictures-zc3gu0636kmldm04.jpg'),
(30, 14, 'rexi', 2, 'yes', 'yes', 'cat', 'Tomcat', 'brown', 'negambo', 'nipuni@gmail.com', '0112230876', 'male', 1, 'Images/cat-pictures-zc3gu0636kmldm04.jpg'),
(33, 16, 'ruby', 2, 'yes', 'yes', 'dog', 'labradore', 'black', 'Galle', 'n@gmail.com', '0112245896', '', 0, 'Images/labrador-retriever-g4716f0d2c_640.jpg'),
(34, 16, 'bullgi', 1, 'yes', 'yes', 'cat', 'Tomcat', 'Brown', 'Gampaha', 'n@gmail.com', '0714568952', 'male', 1, 'Images/2560px-A-Cat.jpg'),
(35, 17, 'shadow', 3, 'yes', 'yes', 'cat', 'Tomcat', 'Brown', 'Gampaha', 'rifnas@gmaii.com', '0112245789', '', 0, 'Images/cat-pictures-zc3gu0636kmldm04.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `profile_image`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$O8EAmRDwXes5E/1V4AKX7.4VE3y10QX0KEiEp0NEU/l5P07YNpDZO', 'uploads/image1.jpg', '2024-08-01 07:49:09'),
(2, 'user1', 'user1@gmail.com', '$2y$10$1TuB/NlwwGfrokbc9QKTyufGYwMD4Y0gpzSCUooRSY4z7JR/snhGy', 'uploads/image2.png', '2024-07-30 20:36:21'),
(11, 'Kamal Silva', 'kamal@gmail.com', '$2y$10$jPRHz6RKqw/zUCAesrzQi.WafEWQW1AEef0tzrhzNEXVdGx4tK9LS', 'uploads/MV5BMjE2MjI2OTk1OV5BMl5BanBnXkFtZTgwNTY1NzM4MDI@._V1_.jpg', '2024-08-08 02:00:55'),
(13, 'Nimal Silva', 'nimal@gmail.com', '$2y$10$h47ZLH.igj.iczZ/lk8baOBF1StT1M.b89Nf1v.5.IaG5BR1NHb/.', 'uploads/MV5BMjE2MjI2OTk1OV5BMl5BanBnXkFtZTgwNTY1NzM4MDI@._V1_.jpg', '2024-08-08 05:40:18'),
(15, 'Udara Manula', 'manula@gmail.com', '$2y$10$0uVBOvGlpxwsn5pqujrL4ejCSQCVicEGSz..Z0blVDIKm0WmFKbGC', 'uploads/MV5BMjE2MjI2OTk1OV5BMl5BanBnXkFtZTgwNTY1NzM4MDI@._V1_.jpg', '2024-08-08 06:59:21'),
(16, 'Nimal Weerasinghe', 'n@gmail.com', '$2y$10$aYcM9SwtdXjA7KM4i3.FruD5UKf277zObnFEqb13PQgAZ4fk6gmQG', 'uploads/MV5BMjE2MjI2OTk1OV5BMl5BanBnXkFtZTgwNTY1NzM4MDI@._V1_.jpg', '2024-08-08 07:25:37'),
(17, 'Mohommad Rifnas', 'rifnas@gmaii.com', '$2y$10$QgZSQmyp.BzOwKC7OLYQYefwnyiJIpMdKobeg.9oGdK963.pQqNRO', 'uploads/WhatsApp Image 2024-08-08 at 11.24.53_54a712ac.jpg', '2024-08-08 10:39:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`pet_id`);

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
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `pet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
