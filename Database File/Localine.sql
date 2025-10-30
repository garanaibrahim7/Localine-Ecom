-- phpMyAdmin SQL Dump
-- version 4.6.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 29, 2023 at 07:10 PM
-- Server version: 5.7.14
-- PHP Version: 5.6.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `localine`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`name`, `email`, `contact`, `gender`, `address`, `password`) VALUES
('Ibrahim Garana', 'iggarana7@gmail.com', '9724115337', 'Male', 'Jetpur - 360 370', '1234'),
('Nishtha Gandhi', 'nishthagandhi123@gmail.com', '9635785485', 'Female', 'Desaivadi, Jetpur - 360 370', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_description` varchar(500) NOT NULL,
  `product_price` int(10) NOT NULL,
  `product_image` varchar(50) NOT NULL,
  `seller` varchar(50) NOT NULL,
  `stock` int(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `product_description`, `product_price`, `product_image`, `seller`, `stock`) VALUES
(15, 'HP Wired Mouse', 'HP Wired Mouse 100 with 1600 DPI Optical Sensor, USB Plug-and -Play', 456, 'uploads/71ZqmiRNQjL._SL1500_.jpg', 'HP Products', 240),
(16, 'Elly Nuts', 'Elly Nuts 100% Natural and Premium Healthy Mix Dry Fruits and Nuts ', 399, 'uploads/716+Hb5aYhL._SL1500_.jpg', 'Elly', 24),
(14, 'Redmi 12 5G', 'Redmi 12 5G (Jade Black, 8GB 256GB)\r\n', 15499, 'uploads/71tCOhEigtL._SL1500_.jpg', 'Xaiomi', 78),
(17, 'Tata Moong Dal', 'Tata Sampann Unpolished Moong Dal, 1kg', 180, 'uploads/61AdBfnafWL._SL1000_.jpg', 'Tata Groceries', 36),
(18, 'Mens Jogger Jeans', 'Urbano Fashion Mens Grey Slim Fit Stretchable Jogger Jeans', 899, 'uploads/71XHxFJ-EgL._UL1500_.jpg', 'Urbano Fashion', 219),
(19, 'Men Printed Shirt', 'Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (J-Mistry)', 399, 'uploads/71kkSLQhcGL._UL1500_.jpg', 'J-Mistry', 155);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `contact`, `gender`, `address`, `password`) VALUES
(1, 'Ibrahim Garana', 'iggarana7@gmail.com', '9724115337', 'male', 'Jetpur - 360 370', '123'),
(2, 'Nishtha Gandhi', 'nishthagandhi123@gmail.com', '9658756987', 'female', 'Desaivadi, Jetpur - 360 370', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `user_cart`
--

CREATE TABLE `user_cart` (
  `id` int(5) NOT NULL,
  `product_id` int(5) NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_cart`
--

INSERT INTO `user_cart` (`id`, `product_id`, `username`) VALUES
(6, 11, 'Ibrahim Garana'),
(7, 9, 'Ibrahim Garana'),
(8, 8, 'Ibrahim Garana'),
(9, 11, 'Ibrahim Garana'),
(10, 12, 'Ibrahim Garana'),
(11, 15, 'Ibrahim Garana'),
(12, 18, 'Ibrahim Garana');

-- --------------------------------------------------------

--
-- Table structure for table `user_orders`
--

CREATE TABLE `user_orders` (
  `order_id` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `order_date` varchar(50) NOT NULL,
  `order_price` int(10) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `by_user` varchar(50) NOT NULL,
  `user_address` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_orders`
--

INSERT INTO `user_orders` (`order_id`, `product_name`, `order_date`, `order_price`, `status`, `by_user`, `user_address`) VALUES
(15, 'Monitor', '10-Sep-2023', 4500, 'Approved', 'Ibrahim Garana', 'Jetpur - 360 370'),
(16, 'Pen Drive', '12-Sep-2023', 850, 'Approved', 'Nishtha Gandhi', 'Desaivadi, Jetpur - 360 370'),
(9, 'Test Product 2', '22-Sep-2023', 150, 'Approved', 'Ibrahim Garana', 'Jetpur - 360 370'),
(24, 'Elly Nuts', '29-Sep-2023', 399, 'Pending', 'Ibrahim Garana', 'Jetpur - 360 370'),
(23, 'Mens Jogger Jeans', '29-Sep-2023', 899, 'Pending', 'Ibrahim Garana', 'Jetpur - 360 370'),
(21, 'Test Product 3', '26-Sep-2023', 250, 'Pending', 'Nishtha Gandhi', 'Desaivadi, Jetpur - 360 370'),
(22, 'Test Product 3', '27-Sep-2023', 250, 'Pending', 'Ibrahim Garana', 'Jetpur - 360 370');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `users` ADD FULLTEXT KEY `name` (`email`,`contact`,`gender`,`address`,`password`);

--
-- Indexes for table `user_cart`
--
ALTER TABLE `user_cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_orders`
--
ALTER TABLE `user_orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `by_user` (`by_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `user_cart`
--
ALTER TABLE `user_cart`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `user_orders`
--
ALTER TABLE `user_orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
