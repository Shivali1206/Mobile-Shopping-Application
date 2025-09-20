-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2021 at 04:12 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.4.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brand_id` int(100) NOT NULL,
  `brand_title` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`brand_id`, `brand_title`) VALUES
(1, 'Apple'),
(2, 'Samsung'),
(3, 'Oneplus'),
(4, 'Oppo'),
(5, 'Vivo'),
(7, 'Realme'),
(8, 'Lenovo'),
(9, 'Motorola'),
(10, 'Xiaomi');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(10) NOT NULL,
  `p_id` int(10) NOT NULL,
  `ip_add` varchar(250) NOT NULL,
  `user_id` int(10) DEFAULT NULL,
  `qty` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `p_id`, `ip_add`, `user_id`, `qty`) VALUES
(1, 6, '::1', 1, 3),
(5, 1, '::1', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cat_id` int(100) NOT NULL,
  `cat_title` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`cat_id`, `cat_title`) VALUES
(12, 'Mobiles');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `trx_id` varchar(255) NOT NULL,
  `p_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `product_id`, `qty`, `trx_id`, `p_status`) VALUES
(1, 1, 1, 1, '9L434522M7706801A', 'Completed'),
(2, 1, 2, 1, '9L434522M7706801A', 'Completed'),
(3, 1, 3, 1, '9L434522M7706801A', 'Completed'),
(4, 1, 1, 1, '8AT7125245323433N', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(100) NOT NULL,
  `product_cat` int(11) NOT NULL,
  `product_brand` int(100) NOT NULL,
  `product_title` varchar(255) NOT NULL,
  `product_price` int(100) NOT NULL,
  `product_qty` int(11) NOT NULL,
  `product_desc` text NOT NULL,
  `product_image` text NOT NULL,
  `product_keywords` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_cat`, `product_brand`, `product_title`, `product_price`, `product_qty`, `product_desc`, `product_image`, `product_keywords`) VALUES
(1, 12, 1, 'APPLE iPhone 11 Pro Max(Midnight Green,64 GB)', 117100, 50, 'Its a Best iphone', 'a10.jpg', 'Apple, mobile, Pro-Max'),
(2, 12, 1, 'APPLE iPhone 13(Pink, 512 GB)', 10900, 250, 'Latest iphone Version..', 'a13.jpg', 'apple, iphone, mobile'),
(4, 12, 2, 'SAMSUNG Galaxy F42 5G (Matte Black, 128 GB) (8 GB RAM) ', 19990, 100, 'Samsung is a good phone', 's2.jpg', 'samsung, mobile, s2'),
(5, 12, 2, 'SAMSUNG Galaxy F22 (Denim Blue, 128 GB) (6 GB RAM)', 14499, 5000, 'Samsung Galaxy F22', 's1.jpg', 'samsung, mobile, s10'),
(6, 12, 3, 'OnePlus One (Silk White, 16 GB)  (3 GB RAM)', 18999, 60, 'Best version Of Oneplus', 'o1.jpeg', 'oneplus, Oneplus one, mobile'),
(7, 12, 3, 'OnePlus Nord 2 5G (Blue Haze, 8GB RAM, 128GB Storage)', 29999, 100, 'Latest version Of Oneplus', 'o2.jpg', 'oneplus, Oneplus Nord, mobile'),
(10, 12, 4, 'OPPO Reno6 Pro 5G (Majestic Gold, 256 GB)', 30999, 600, 'Best camera Mobile', 'op1.jpg', 'OPPO, Oppo Reno6, Mobile'),
(11, 12, 4, 'OPPO F19s (Glowing Black, 128 GB)', 19990, 10, 'Best Camera Mobile', 'op2.jpg', 'Oppo, Oppo F19s, mobile'),
(12, 12, 5, 'vivo X70 Pro (Aurora Dawn, 128 GB)(8 GB RAM)', 46490, 200, 'Latest Vivo Mobile', 'v1.jpg', 'Vivo, Vivo X70 Pro, Mobile'),
(13, 12, 5, 'vivo Y21 (Midnight Blue, 64 GB)(4 GB RAM)', 13990, 10, 'Vivo Mobile', 'v2.png', 'vivo, vivo Y21, mobile'),
(14, 12, 7, 'realme 8 5G (Supersonic Blue, 128 GB)(4 GB RAM)', 16499, 50, 'Realme Mobile', 'r1.jpg', 'Realme, realme 8, Mobile'),
(15, 12, 7, 'realme GT NEO 2 (NEO Blue, 256 GB)(12 GB RAM)', 35990, 100, 'latest Realme Mobile', 'r2.jpg', 'Realme, realme GT NEO 2 , mobile'),
(16, 12, 8, 'Lenovo Z2 Plus (Black, 64 GB)  (4 GB RAM)', 19999, 20, 'Lenovo Z2 Plus Mobile', 'l2.jpeg', 'Lenovo, Lenovo Z2 Plus, Mobile'),
(17, 12, 8, 'Lenovo Z6 Pro (Black, 128 GB)(8 GB RAM)', 39999, 100, 'latest Lenovo Z6 Pro Mobile', 'l1.jpeg', 'Lenov, Lenovo Z6 Pro , mobile'),
(18, 12, 9, 'MOTOROLA G9 (Forest Green, 64 GB)(4 GB RAM)', 10999, 100, 'Moto G9 Mobile', 'm1.jpeg', 'MOTOROLA, MOTOROLA G9, Mobile'),
(19, 12, 9, 'Moto G 5G (Frosted Silver, 128 GB)  (6 GB RAM)', 20999, 200, 'Moto G Mobile', 'm2.jpeg', 'Motorola, Moto G, Mobile'),
(20, 12, 10, 'Xiaomi 11Lite NE (Tuscany Coral, 128 GB)(8 GB RAM)', 29985, 20, 'Xiaomi 11Lite NE', 'x1.jpg', 'Xiaomi, Xiaomi 11Lite NE, Mobile'),
(21, 12, 10, 'Mi 11X (Cosmic Black, 128 GB) (6 GB RAM)', 23549, 200, 'Mi 11X Mobile', 'x2.jpg', 'Xiaomi Mi 11X, Mobile');

-- --------------------------------------------------------

--
-- Table structure for table `user_info`
--

CREATE TABLE `user_info` (
  `user_id` int(10) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(300) NOT NULL,
  `password` varchar(300) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `address1` varchar(300) NOT NULL,
  `address2` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_info`
--

INSERT INTO `user_info` (`user_id`, `first_name`, `last_name`, `email`, `password`, `mobile`, `address1`, `address2`) VALUES
(1, 'Shivali', 'Pandhare', 'shivalipandhare@gmail.com', 'shivali@12', '7821990752', 'Hanuman Nagar Bhawani Peth, Solapur', 'Jule Solapur'),
(2, 'Shivali', 'Pandhare', 'shivali@gmail.com', '69eb4f1107087d2d53608dd394b5832c', '7821990752', 'Hanuman Nagar Bhawani Peth, Solapur', 'Jule Solapur');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `fk_product_cat` (`product_cat`),
  ADD KEY `fk_product_brand` (`product_brand`);

--
-- Indexes for table `user_info`
--
ALTER TABLE `user_info`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brand_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `user_info`
--
ALTER TABLE `user_info`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
