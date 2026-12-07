-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 07, 2026 at 08:19 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250303`
--

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` int(10) UNSIGNED NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `ImageURL` varchar(255) NOT NULL,
  `ImageAlt` varchar(150) NOT NULL,
  `LevelID` int(10) UNSIGNED NOT NULL,
  `LengthWeeks` tinyint(3) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `Title`, `Description`, `ImageURL`, `ImageAlt`, `LevelID`, `LengthWeeks`) VALUES
(1, 'Maths', 'Learn algebra and shapes step by step.', 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=800', 'Maths book with numbers and shapes', 1, 6),
(2, 'Science', 'Learn physics, chemistry and biology.', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=800', 'Science lab with flasks', 2, 8),
(3, 'English', 'Improve your grammar, reading and essay writing.', 'https://images.unsplash.com/photo-1457369804613-52c61a468e7d?w=800', 'An open book on a table', 1, 5),
(4, 'History', 'Explore key events from Nepal and the world.', 'https://images.unsplash.com/photo-1461360370896-922624d12aa1?w=800', 'Old books and a globe', 2, 4);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseID` int(10) unsigned
,`CourseTitle` varchar(100)
,`LevelName` varchar(30)
,`TypeName` varchar(30)
,`ResourceTitle` varchar(150)
,`ResourceURL` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `PhoneNumber` bigint(100) NOT NULL,
  `CustomerID` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`PhoneNumber`, `CustomerID`) VALUES
(9841000001, 201),
(9841000009, 201),
(9862000002, 203);

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` int(10) NOT NULL,
  `CustomerName` varchar(255) NOT NULL,
  `CustomerCity` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
(201, 'Sunita Rai', 'Kathmandu'),
(203, 'Rajan Thapa', 'Pokhara');

-- --------------------------------------------------------

--
-- Table structure for table `ImportantDates`
--

CREATE TABLE `ImportantDates` (
  `DateID` int(10) UNSIGNED NOT NULL,
  `CourseID` int(10) UNSIGNED DEFAULT NULL,
  `EventTitle` varchar(100) NOT NULL,
  `EventDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `ImportantDates`
--

INSERT INTO `ImportantDates` (`DateID`, `CourseID`, `EventTitle`, `EventDate`) VALUES
(1, 1, 'Maths quiz', '2026-12-05'),
(2, 2, 'Science report', '2026-12-10'),
(3, NULL, 'Exams start', '2026-12-20');

-- --------------------------------------------------------

--
-- Table structure for table `Levels`
--

CREATE TABLE `Levels` (
  `LevelID` int(10) UNSIGNED NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Levels`
--

INSERT INTO `Levels` (`LevelID`, `LevelName`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(10) NOT NULL,
  `ProductID` int(10) NOT NULL,
  `CustomerID` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `ProductID`, `CustomerID`) VALUES
(101, 301, 201),
(103, 302, 201),
(102, 301, 203);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(10) NOT NULL,
  `ProductName` varchar(255) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`) VALUES
(301, 'Wireless Mouse', 850.00),
(302, 'USB-C Cable', 350.00);

-- --------------------------------------------------------

--
-- Table structure for table `Resources`
--

CREATE TABLE `Resources` (
  `ResourceID` int(10) UNSIGNED NOT NULL,
  `CourseID` int(10) UNSIGNED NOT NULL,
  `TypeID` int(10) UNSIGNED NOT NULL,
  `Title` varchar(150) NOT NULL,
  `ResourceURL` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resources`
--

INSERT INTO `Resources` (`ResourceID`, `CourseID`, `TypeID`, `Title`, `ResourceURL`) VALUES
(1, 1, 1, 'Algebra summary', '#notes'),
(2, 1, 2, 'Maths test 1', '#notes'),
(3, 1, 3, 'Introduction to algebra', 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4'),
(4, 2, 1, 'Laws of motion', '#notes'),
(5, 2, 2, 'Science quiz', '#notes'),
(6, 3, 1, 'How to write an essay', '#notes'),
(7, 3, 2, 'Grammar sheet', '#notes'),
(8, 3, 4, 'Pronunciation practice', 'https://samplelib.com/mp3/sample-3s.mp3');

-- --------------------------------------------------------

--
-- Table structure for table `ResourceTypes`
--

CREATE TABLE `ResourceTypes` (
  `TypeID` int(10) UNSIGNED NOT NULL,
  `TypeName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `ResourceTypes`
--

INSERT INTO `ResourceTypes` (`TypeID`, `TypeName`) VALUES
(4, 'Audio'),
(1, 'Note'),
(2, 'Practice Paper'),
(3, 'Video');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_CustomerOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_CustomerOrders` (
`Customer` varchar(255)
,`OrderID` int(10)
,`ProductName` varchar(255)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`),
  ADD UNIQUE KEY `uq_course_title` (`Title`),
  ADD KEY `fk_course_level` (`LevelID`);

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`PhoneNumber`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `ImportantDates`
--
ALTER TABLE `ImportantDates`
  ADD PRIMARY KEY (`DateID`),
  ADD KEY `fk_date_course` (`CourseID`);

--
-- Indexes for table `Levels`
--
ALTER TABLE `Levels`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `uq_level_name` (`LevelName`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`,`ProductID`),
  ADD KEY `ProductID` (`ProductID`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Resources`
--
ALTER TABLE `Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `fk_resource_course` (`CourseID`),
  ADD KEY `fk_resource_type` (`TypeID`);

--
-- Indexes for table `ResourceTypes`
--
ALTER TABLE `ResourceTypes`
  ADD PRIMARY KEY (`TypeID`),
  ADD UNIQUE KEY `uq_type_name` (`TypeName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ImportantDates`
--
ALTER TABLE `ImportantDates`
  MODIFY `DateID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Levels`
--
ALTER TABLE `Levels`
  MODIFY `LevelID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Resources`
--
ALTER TABLE `Resources`
  MODIFY `ResourceID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ResourceTypes`
--
ALTER TABLE `ResourceTypes`
  MODIFY `TypeID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250303`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`CourseID` AS `CourseID`, `c`.`Title` AS `CourseTitle`, `l`.`LevelName` AS `LevelName`, `t`.`TypeName` AS `TypeName`, `r`.`Title` AS `ResourceTitle`, `r`.`ResourceURL` AS `ResourceURL` FROM (((`Courses` `c` join `Levels` `l` on(`c`.`LevelID` = `l`.`LevelID`)) join `Resources` `r` on(`r`.`CourseID` = `c`.`CourseID`)) join `ResourceTypes` `t` on(`r`.`TypeID` = `t`.`TypeID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `vw_CustomerOrders`
--
DROP TABLE IF EXISTS `vw_CustomerOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250303`@`localhost` SQL SECURITY DEFINER VIEW `vw_CustomerOrders`  AS SELECT `c`.`CustomerName` AS `Customer`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName` FROM ((`Customers` `c` join `Orders` `o` on(`c`.`CustomerID` = `o`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Courses`
--
ALTER TABLE `Courses`
  ADD CONSTRAINT `fk_course_level` FOREIGN KEY (`LevelID`) REFERENCES `Levels` (`LevelID`) ON UPDATE CASCADE;

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `ImportantDates`
--
ALTER TABLE `ImportantDates`
  ADD CONSTRAINT `fk_date_course` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Resources`
--
ALTER TABLE `Resources`
  ADD CONSTRAINT `fk_resource_course` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_resource_type` FOREIGN KEY (`TypeID`) REFERENCES `ResourceTypes` (`TypeID`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
