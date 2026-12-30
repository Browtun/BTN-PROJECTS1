-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 02, 2024 at 12:34 AM
-- Server version: 5.7.24
-- PHP Version: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shophonda`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `Car_ID` int(11) NOT NULL,
  `Model` varchar(100) NOT NULL,
  `Year` int(11) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Stock` int(11) DEFAULT '0',
  `description` text,
  `specifications` text,
  `features` text,
  `image_url` varchar(255) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `transmission` varchar(50) DEFAULT NULL,
  `engine` varchar(100) DEFAULT NULL,
  `fuel_type` enum('Petrol','Hybrid','Diesel') DEFAULT 'Petrol'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`Car_ID`, `Model`, `Year`, `Price`, `Stock`, `description`, `specifications`, `features`, `image_url`, `color`, `transmission`, `engine`, `fuel_type`) VALUES
(1, 'Honda Civic', 2024, '1250000.00', 3, 'Honda Civic ใหม่ มาพร้อมกับการออกแบบที่ล้ำสมัย สปอร์ตหรู', 'เครื่องยนต์ 1.5 ลิตร VTEC TURBO, ระบบเกียร์ CVT, ระบบความปลอดภัย Honda SENSING', 'ระบบ Honda SENSING, หน้าจอแสดงผล 9 นิ้ว, ระบบเชื่อมต่อสมาร์ทโฟน', 'assets/images/cars/CivicHEVRS.jpg', 'สีดำ Crystal Black', 'CVT', '1.5L VTEC TURBO', 'Petrol'),
(2, 'Honda City', 2024, '579000.00', 8, 'Honda City ใหม่ ยนตรกรรมซีดานที่ให้คุณได้มากกว่า', 'เครื่องยนต์ 1.0 ลิตร VTEC TURBO, ระบบเกียร์ CVT', 'ระบบเชื่อมต่อ Apple CarPlay, กล้องมองภาพรวม, ระบบนำทาง', 'assets/images/cars/city.jpg', 'สีขาว Platinum White Pearl', 'CVT', '1.0L VTEC TURBO', 'Petrol'),
(3, 'CR-V e:HEV RS', 2024, '1900000.00', 3, 'CR-V e:HEV RS ใหม่ มาพร้อมกับการออกแบบที่ล้ำสมัย สปอร์ตหรู', 'เครื่องยนต์ 1.5 ลิตร VTEC TURBO, ระบบเกียร์ CVT, ระบบความปลอดภัย Honda SENSING', 'ระบบ Honda SENSING, หน้าจอแสดงผล 9 นิ้ว, ระบบเชื่อมต่อสมาร์ทโฟน', 'assets/images/cars/1733085265_crv.jpg', NULL, 'CVT', '2.0 EHEV', 'Petrol'),
(4, 'Accord e:HEV RS', 2024, '1799000.00', 3, 'Sport Luxury Design\r\nตัวตนอีกระดับ…สัมผัสได้ตั้งแต่แรกเห็น กับเส้นสายรอบคันที่มอบอารมณ์สปอร์ตพรีเมียมในทุกมิติ สะกดทุกสายตาด้วยกระจังหน้าดีไซน์ใหม่สไตล์สปอร์ต เสริมความหรูหราอีกขั้นด้วยวัสดุสีดำ Piano Black ลงตัวเป็นหนึ่งเดียวกับไฟหน้าและไฟท้ายแบบ LED พร้อมไฟเลี้ยวแบบ LED Sequential ที่เผยให้ทุกองศาโดดเด่นเกินใคร', 'ขุมพลังมอเตอร์ไฟฟ้าแรงบิดสูงสุด 335 นิวตัน-เมตร และแบตเตอรี่ลิเธียม-ไอออนที่มีประสิทธิภาพสูง ผสานการทำงานกับเครื่องยนต์ขนาด 2.0 ลิตร Direct injection เปิดประสบการณ์ขับขี่ที่ทรงพลัง แรง ตอบสนองดั่งใจ มอบอัตราการประหยัดน้ำมันที่ดีเยี่ยม ทั้งยังเป็นมิตรต่อสิ่งแวดล้อม ด้วยการปล่อยก๊าซคาร์บอนไดออกไซด์ต่ำ เพื่อโลกที่ดีกว่าในอนาคต', 'Honda Accord e:HEV with Google built-in\r\nฮอนด้า แอคคอร์ด อี:เอชอีวี ใหม่ ที่มาพร้อมแอปพลิเคชัน และบริการของ Google ทั้งระบบ Google Assistant, Google Maps และอีกหลากหลายแอปพลิเคชันบน Google Play ที่พร้อมช่วยเหลือ และเชื่อมต่อไลฟ์สไตล์คุณกับรถเป็นหนึ่งเดียว เพื่อประสบการณ์ขับขี่ที่สมาร์ทในอีกขั้น', 'assets/images/cars/1733087648_AccordeHEVRS.jpg', NULL, 'E-CVT', '2', 'Petrol');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `Customer_ID` int(11) NOT NULL,
  `First_Name` varchar(50) DEFAULT NULL,
  `Last_Name` varchar(50) DEFAULT NULL,
  `Phone_Number` varchar(20) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Address` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`Customer_ID`, `First_Name`, `Last_Name`, `Phone_Number`, `Email`, `Address`) VALUES
(1, 'มาลี', 'สวยมาก', '0854514756', 'totti888@gmail.com', '78/5 sp lls sd xczcz'),
(2, 'มาลี', 'สวยมาก', '0854514756', 'totti888@gmail.com', '78/5 sp lls sd xczcz'),
(21, 'นสยหก', 'หฟกฟหก', '0999871827', 'Browtunx2@gmail.com', '0341 13 หฟ 13 หฟก 13'),
(22, 'ณภัทร', 'สมบัติ', '0805415751', 'admin1@gmail.com', '0341 13 หฟ 13 หฟก 13'),
(23, 'ณภัทร', 'สมบัติหอม', '0805415751', 'ad31n@gmail.com', '0341 13 หฟ 13 หฟก 13');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `Employee_ID` int(11) NOT NULL,
  `First_Name` varchar(50) DEFAULT NULL,
  `Last_Name` varchar(50) DEFAULT NULL,
  `Position` varchar(50) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `salary` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`Employee_ID`, `First_Name`, `Last_Name`, `Position`, `phone`, `email`, `salary`) VALUES
(3, 'นายภูวนัย', 'เพาะไธสง', 'ผู้จัดการ', '09999999', 'ad31n@gmail.com', '220000.00'),
(4, 'ณภัทร', 'สมบัติหอม', 'พนักงานบริการ', '0831127687', 'admin@gmail.com', '15000.00'),
(5, 'อภิชิต', 'งงจัง', 'พนักงานขาย', '09999995', 'ad31n@gmail.com', '10000.00');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `Payment_ID` int(11) NOT NULL,
  `Sale_ID` int(11) DEFAULT NULL,
  `Payment_Date` date DEFAULT NULL,
  `Payment_Amount` decimal(10,2) DEFAULT NULL,
  `Payment_Method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`Payment_ID`, `Sale_ID`, `Payment_Date`, `Payment_Amount`, `Payment_Method`) VALUES
(1, 2, '2024-12-01', '1900000.00', 'bank_transfer'),
(2, 3, '2024-12-01', '1799000.00', 'bank_transfer'),
(3, 4, '2024-12-02', '1250000.00', 'credit_card');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `Sale_ID` int(11) NOT NULL,
  `Customer_ID` int(11) DEFAULT NULL,
  `Car_ID` int(11) DEFAULT NULL,
  `Sale_Date` date DEFAULT NULL,
  `Total_Amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`Sale_ID`, `Customer_ID`, `Car_ID`, `Sale_Date`, `Total_Amount`) VALUES
(2, 21, 3, '2024-12-01', '1900000.00'),
(3, 22, 4, '2024-12-01', '1799000.00'),
(4, 23, 1, '2024-12-02', '1250000.00');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `Service_ID` int(11) NOT NULL,
  `Car_ID` int(11) NOT NULL,
  `Employee_ID` int(11) DEFAULT NULL,
  `Service_Date` date NOT NULL,
  `Service_Type` varchar(100) NOT NULL,
  `Service_Details` text,
  `Status` enum('Pending','Completed','In Progress') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`Service_ID`, `Car_ID`, `Employee_ID`, `Service_Date`, `Service_Type`, `Service_Details`, `Status`) VALUES
(1, 1, NULL, '2024-12-02', 'ตรวจเช็คระยะ', '', 'Pending'),
(2, 2, 5, '2024-12-02', '', 'หฟกฟหกฟหก', 'Pending'),
(3, 1, 5, '2024-12-02', '', 'หฟก', 'Pending'),
(4, 1, 5, '2024-12-02', '', 'หฟก', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `first_name`, `last_name`, `email`, `phone_number`, `phone`, `role`, `created_at`) VALUES
(1, 'admin', '11', 'Admin', 'User', 'admin@honda.com', NULL, NULL, 'admin', '2024-11-30 09:59:06'),
(2, 'sa123', '6512bd43d9caa6e02c990b0a82652dca', 'ฟหกฟหก', 'หฟฟหก', 'aa1@gmail.com', NULL, '0831127687', 'customer', '2024-11-30 10:08:42'),
(3, 'ss11', '6512bd43d9caa6e02c990b0a82652dca', 'ฟหกฟหก', 'หฟฟหก', 'ad31n@gmail.com', NULL, '0999871827', 'customer', '2024-11-30 10:08:55'),
(4, 'pp12', '6512bd43d9caa6e02c990b0a82652dca', 'สมใจ', 'หฟฟหก', 'Bro123x2@gmail.com', NULL, '0999999123', 'customer', '2024-11-30 10:10:49'),
(6, 'ad', '6512bd43d9caa6e02c990b0a82652dca', 'Admin', 'User', 'admin@1nda.com', NULL, NULL, 'admin', '2024-11-30 10:12:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`Car_ID`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`Customer_ID`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`Employee_ID`) USING BTREE;

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`Payment_ID`),
  ADD KEY `payments_ibfk_1` (`Sale_ID`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`Sale_ID`),
  ADD KEY `sales_ibfk_1` (`Customer_ID`),
  ADD KEY `Car_ID` (`Car_ID`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`Service_ID`),
  ADD KEY `Car_ID` (`Car_ID`),
  ADD KEY `Employee_ID` (`Employee_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `Car_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `Customer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `Employee_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `Payment_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `Sale_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `Service_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`Sale_ID`) REFERENCES `sales` (`Sale_ID`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`Customer_ID`) REFERENCES `customers` (`Customer_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`Car_ID`) REFERENCES `cars` (`Car_ID`);

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`Car_ID`) REFERENCES `cars` (`Car_ID`),
  ADD CONSTRAINT `services_ibfk_2` FOREIGN KEY (`Employee_ID`) REFERENCES `employees` (`Employee_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
