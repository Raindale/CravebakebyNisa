-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2024 at 09:56 AM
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
-- Database: `use`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `password`) VALUES
(1, 'admin', 'a642a77abd7d4f51bf9226ceaf891fcbb5b299b8');

-- --------------------------------------------------------

--
-- Table structure for table `bento`
--

CREATE TABLE `bento` (
  `id` varchar(10) NOT NULL,
  `image` varchar(255) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cake_type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bento`
--

INSERT INTO `bento` (`id`, `image`, `menu_name`, `price`, `description`, `cake_type`) VALUES
('BC001', 'ben1.jpg', 'Small Red Hearts', 350.00, '', NULL),
('BC002', 'ben2.jpg', 'Galaxy', 370.00, '', NULL),
('BC003', 'ben3.jpg', 'Daisy Flower', 400.00, '', NULL),
('BC004', 'ben4.jpg', '3rd Cat', 400.00, '', NULL),
('BC005', 'ben5.jpg', 'Halloween', 420.00, '', NULL),
('BC006', 'ben9.jpg', 'Pink Swoosh', 350.00, '', NULL),
('BC007', 'ben11.jpg', 'Cute Teddy', 430.00, '', NULL),
('BC008', 'ben14.jpg', 'Cat', 400.00, '', NULL),
('BC009', 'ben16.jpg', 'Number Cake', 350.00, '', NULL),
('BC010', 'ben6.jpg', 'Heart Cake', 450.00, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bulk`
--

CREATE TABLE `bulk` (
  `id` varchar(10) NOT NULL,
  `image` varchar(255) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cake_type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bulk`
--

INSERT INTO `bulk` (`id`, `image`, `menu_name`, `price`, `description`, `cake_type`) VALUES
('BK001', 'bulk5.jpg', 'Bul order ', 3500.00, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `quantity` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cupcake`
--

CREATE TABLE `cupcake` (
  `id` varchar(10) NOT NULL,
  `image` varchar(255) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text NOT NULL,
  `cake_type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cupcake`
--

INSERT INTO `cupcake` (`id`, `image`, `menu_name`, `price`, `description`, `cake_type`) VALUES
('CC001', 'cupcake-1.jpg', 'Elsa', 950.00, '', NULL),
('CC002', 'cupcake-2.jpg', 'Unicorn', 750.00, '', NULL),
('CC003', 'cupcake-3.jpg', 'Purple Swish', 850.00, '', NULL),
('CC004', 'cupcake-4.jpg', 'Taylor Swift', 750.00, '', NULL),
('CC005', 'cupcake-5.jpg', 'Gender Reveal', 950.00, '', NULL),
('CC006', 'cupcake-6.jpg', 'Purple Flower Bouquet', 1350.00, '', NULL),
('CC007', 'cupcake-7.jpg', 'Pink Swirl', 700.00, '', NULL),
('CC008', 'cupcake-9.jpg', 'Simple White', 700.00, '', NULL),
('CC009', 'cupcake-10.jpg', 'Babrie', 700.00, '', NULL),
('CC010', 'cupcake-11.jpg', 'Gender Reveal 2', 700.00, '', NULL),
('CC011', 'cupcake-12.jpg', 'Red Swirl', 700.00, '', NULL),
('CC012', 'catalog2.jpg', '3rd Dog', 1000.00, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL COMMENT '1 if verified 0 if not',
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `address` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `numbercake`
--

CREATE TABLE `numbercake` (
  `id` varchar(10) NOT NULL,
  `image` varchar(255) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text NOT NULL,
  `cake_type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `numbercake`
--

INSERT INTO `numbercake` (`id`, `image`, `menu_name`, `price`, `description`, `cake_type`) VALUES
('NC001', 'numcake1.jpg', 'Flower Number Cake', 1100.00, '', NULL),
('NC002', 'num2.jpg', 'Batman', 900.00, '', NULL),
('NC003', 'num1.jpg', 'Nike ', 900.00, '', NULL),
('NC004', 'num3.jpg', 'Mermaid ', 1000.00, '', NULL),
('NC005', 'num4.jpg', 'One Piece', 900.00, '', NULL),
('NC006', 'num7.jpg', 'Chicago Bulls', 900.00, '', NULL),
('NC007', 'num5.jpg', 'Soccer', 1000.00, '', NULL),
('NC008', 'num8.jpg', 'Pink Floral', 1100.00, '', NULL),
('NC009', 'num9.jpg', 'Red/Pink Floral', 1250.00, '', NULL),
('NC010', 'num10.jpg', 'Mushroom', 1250.00, '', NULL),
('NC011', 'num11.jpg', 'Barbie', 1000.00, '', NULL),
('NC012', 'num12.jpg', 'Rainbow', NULL, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` date NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_summary`
--

CREATE TABLE `order_summary` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `order_id` int(11) NOT NULL,
  `menu_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `payment_method` enum('gcash','cod') NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','paid','delivered') DEFAULT 'pending',
  `reference_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roundcake`
--

CREATE TABLE `roundcake` (
  `id` varchar(10) NOT NULL,
  `image` varchar(255) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text NOT NULL,
  `cake_type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roundcake`
--

INSERT INTO `roundcake` (`id`, `image`, `menu_name`, `price`, `description`, `cake_type`) VALUES
('RC001', 'roud10.jpg', 'Pink Night Cake', 1900.00, '', NULL),
('RC002', 'roun5.jpg', 'Sky', 1200.00, '', NULL),
('RC003', 'round3.jpg', 'Doctor/Nurse Cake', 1350.00, '', NULL),
('RC004', 'round15.jpg', 'Cute Duck', 2200.00, '', NULL),
('RC005', 'round14.jpg', 'Pink Teddy', 2000.00, '', NULL),
('RC006', 'round13.jpg', 'Golden', 2300.00, '', NULL),
('RC007', 'round12.jpg', 'Pink Butterfly', 1350.00, '', NULL),
('RC008', 'round7.jpg', 'Cherry on Top', 1500.00, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bento`
--
ALTER TABLE `bento`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bulk`
--
ALTER TABLE `bulk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cupcake`
--
ALTER TABLE `cupcake`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `numbercake`
--
ALTER TABLE `numbercake`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_summary`
--
ALTER TABLE `order_summary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roundcake`
--
ALTER TABLE `roundcake`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_summary`
--
ALTER TABLE `order_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
