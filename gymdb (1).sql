-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 10:24 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gymdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `assigned_plans`
--

CREATE TABLE `assigned_plans` (
  `assign_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `assigned_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assigned_plans`
--

INSERT INTO `assigned_plans` (`assign_id`, `member_id`, `trainer_id`, `plan_id`, `assigned_date`) VALUES
(4, 3, 2, 7, '2025-11-04 06:23:32'),
(5, 5, 3, 6, '2025-11-04 07:23:15'),
(6, 7, 7, 6, '2025-11-02 18:30:00'),
(7, 6, 3, 7, '2025-11-05 07:16:31'),
(8, 1, 3, 7, '2025-11-05 08:48:29');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` enum('Present','Absent') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','trainer') DEFAULT 'trainer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `member_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `trainer_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `name`, `gender`, `age`, `phone`, `email`, `join_date`, `plan_id`, `trainer_id`) VALUES
(1, 'Samiksha Wankhade', 'Female', 20, '7456981230', 'samikshawankhade5@gmail.com', '2025-11-04', 2, 3),
(3, 'Priyanka Modanwal', 'Female', 20, '1234567890', 'priyanka@gmail.com', '2025-10-08', 7, 2),
(4, 'Vishal Modanwal', 'Male', 25, '1478523690', 'vishal@gmail.com', '2025-09-12', 7, 3),
(5, 'Rakshita Yadav', 'Female', 20, '9594594648', 'rakshita@gmail.com', '2025-08-06', 5, 7),
(6, 'Vindya gupta', 'Female', 23, '123654789', 'vindya@gmail.com', '2025-10-10', 3, 3),
(7, 'Shubham Sahu', 'Male', 23, '8928016493', 'shubham@gmail.com', '2025-09-05', 3, 6),
(10, 'krish ', 'Male', 31, '1230130123', 'krish@gmail.com', '2025-11-02', 4, 5);

-- --------------------------------------------------------

--
-- Table structure for table `member_trainers`
--

CREATE TABLE `member_trainers` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `assigned_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member_trainers`
--

INSERT INTO `member_trainers` (`id`, `member_id`, `trainer_id`, `assigned_date`) VALUES
(1, 1, 2, '2025-11-04'),
(2, 3, 3, '2025-11-04'),
(4, 7, 4, '2025-11-05');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `payment_mode` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `member_id`, `plan_id`, `amount`, `payment_date`, `payment_mode`) VALUES
(2, 1, 1, 1400.00, '2025-11-03', 'Cash'),
(3, 3, 7, 20000.00, '2025-11-04', 'UPI');

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `plan_id` int(11) NOT NULL,
  `plan_name` varchar(50) DEFAULT NULL,
  `duration_months` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`plan_id`, `plan_name`, `duration_months`, `amount`, `description`) VALUES
(1, 'Silver Plan', 2, 6000.00, 'adscdv'),
(6, 'gold plan', 6, 10000.00, 'gold plan for 6 months'),
(7, 'diamond membership', 12, 20000.00, 'for 1 year exclusive plan'),
(11, 'Platinum Membership', 24, 30000.00, 'hiiii');

-- --------------------------------------------------------

--
-- Table structure for table `trainers`
--

CREATE TABLE `trainers` (
  `trainer_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainers`
--

INSERT INTO `trainers` (`trainer_id`, `name`, `phone`, `specialization`, `salary`, `email`) VALUES
(2, 'Ayaan Sharma', '7896325410', 'kick boxing', 25000.00, 'ayansharma12@gmail.com'),
(3, 'Kashish Singh', '7456981230', 'Group Excersise', 25000.00, 'kashish12@gmail.com'),
(4, 'Rahul Gandhi', '7896325410', 'Nutrition Coach/ Weight Loss', 20000.00, 'rahulandhi123@gmail.com'),
(7, 'Rajiv kapoor', '147147147', 'Strength training', 30000.00, 'rajiv@gmail.com'),
(9, 'Aman Ansari', '65956956', 'Strength training', 30000.00, 'aman@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_attendance`
--

CREATE TABLE `trainer_attendance` (
  `id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainer_attendance`
--

INSERT INTO `trainer_attendance` (`id`, `trainer_id`, `date`, `status`) VALUES
(1, 3, '2025-11-05', 'Present'),
(2, 7, '2025-11-05', 'Absent'),
(3, 2, '2025-11-05', 'Present'),
(4, 4, '2025-11-05', 'Present'),
(5, 9, '2025-11-05', 'Present');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_login`
--

CREATE TABLE `trainer_login` (
  `id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trainer_salary`
--

CREATE TABLE `trainer_salary` (
  `salary_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `month` varchar(30) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainer_salary`
--

INSERT INTO `trainer_salary` (`salary_id`, `trainer_id`, `amount`, `month`, `payment_date`) VALUES
(3, 3, 25000.00, 'october 2025', '2025-10-04'),
(5, 4, 30000.00, '2025-09', '2025-09-03'),
(7, 2, 25000.00, '2025-10', '2025-10-04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','trainer','member') NOT NULL,
  `reference_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password`, `role`, `reference_id`) VALUES
(1, '', 'SamikshaBhoomi', 'admin', NULL),
(2, '', '$2y$10$NKQA5MHPqGMAcFfCS8XwjO0N3cXqAOqcpI0evcJjVs5apGOUae0ti', 'admin', NULL),
(3, 'admin@fitnesshubgymsakinaka.com', '$2y$10$NKQA5MHPqGMAcFfCS8XwjO0N3cXqAOqcpI0evcJjVs5apGOUae0ti', 'admin', NULL),
(4, 'admin@fitnesshubgymsakinaka.com', '$2y$10$KdmWkmzpBG0RbblSw23p4ue031L2ovAL.Yz5cp2vXM30m3iE1macu', 'admin', NULL),
(5, 'admin@fitnesshubgymsakinaka.com', '$2y$10$mGb8xnbE2TyeqqWStKlESeAWxHA1Er7rNLFWBKssYKif0qbq3uUWK', 'admin', NULL),
(6, 'admin@fitnesshub.com', '<?php echo password_hash(\"SamikshaBhoomi\", PASSWORD_DEFAULT); ?>', 'admin', NULL),
(7, 'admin@fitnesshub.com', '$2y$10$euqtG2GovYdtvWOwgKtq4uX8iiQlUL8SMcZ.LMlZ8fn2U9nKRzz8y', 'admin', NULL),
(8, 'admin@gmail.com', '$2y$10$RFkeFG.64vzKHEl3NAWoZ.lnwFqoWJHf7dzOpUCym5q0iyQrNLYNq', 'admin', NULL),
(9, 'kashish12@gmail.com', '7456981230', 'trainer', 3),
(10, 'rahulandhi123@gmail.com', '7896325410', 'trainer', 4),
(12, 'priyanka@gmail.com', '$2y$10$L3CcKIlrDHY3m9kln0rsvud24QqrK6/ctwEmZpU45hqxgRgkGRGtW', 'member', 3),
(13, 'vishal@gmail.com', '$2y$10$7X3B3NYlMJjUCtQ/3Fg1pusr5NrG00D5Suoo1L8OUgt9klmpJ0Ruq', 'member', 4),
(14, 'rakshita@gmail.com', '$2y$10$1wAKU8c6oskc/AM9MVOH2uNYTrOCSs6VEsoCNARj3HDM1LwhTEDq2', 'member', 5),
(16, 'rajiv@gmail.com', '$2y$10$S.NEIgu/6QhR7DCEick./u/SdztdDVYip312IMLo1m4W6q5x.3Vse', 'trainer', 7),
(17, 'vindya@gmail.com', '$2y$10$8aZ.CNBlV4.qF7isAmF3muX5HYd4uuJ45r0qOAuKT6BccMegL7KQK', 'member', 6),
(18, 'shubham@gmail.com', '$2y$10$NURlAWhabmFme2zW2eFAaeEMSDnIaSZW9bCWIotJOeLm26eN4KE2a', 'member', 7),
(19, 'adf@gmail.com', '$2y$10$HdGfT1aJN6XJfgVSUJuIOeYko38OE7dax5D2r4QoNqGkSzZC2KQB6', 'member', 8),
(21, 'abcde@gmauil.com', '$2y$10$36iAJN8J0Eh/r0RU.yi1Gult2zTBlPZJiULg62ZHmI/iEwqgochJy', 'member', 9),
(22, 'krish@gmail.com', '$2y$10$0P4kpLI6wVhzAK5ciGIc8ei2RWN1g9PwpfNudqm00TU7sg8ZpTkfO', 'member', 10),
(23, 'aman@gmail.com', '$2y$10$/lA4U4mnB7BJZv0z9ID.9u2.WeLeOeWPR.WHnLHbfQgx0zRl8GYEu', 'trainer', 9);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assigned_plans`
--
ALTER TABLE `assigned_plans`
  ADD PRIMARY KEY (`assign_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `trainer_id` (`trainer_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `member_trainers`
--
ALTER TABLE `member_trainers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`plan_id`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`trainer_id`);

--
-- Indexes for table `trainer_attendance`
--
ALTER TABLE `trainer_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trainer_login`
--
ALTER TABLE `trainer_login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `trainer_salary`
--
ALTER TABLE `trainer_salary`
  ADD PRIMARY KEY (`salary_id`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assigned_plans`
--
ALTER TABLE `assigned_plans`
  MODIFY `assign_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `member_trainers`
--
ALTER TABLE `member_trainers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `plan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `trainer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `trainer_attendance`
--
ALTER TABLE `trainer_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `trainer_login`
--
ALTER TABLE `trainer_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trainer_salary`
--
ALTER TABLE `trainer_salary`
  MODIFY `salary_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assigned_plans`
--
ALTER TABLE `assigned_plans`
  ADD CONSTRAINT `assigned_plans_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assigned_plans_ibfk_2` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assigned_plans_ibfk_3` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`plan_id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`);

--
-- Constraints for table `member_trainers`
--
ALTER TABLE `member_trainers`
  ADD CONSTRAINT `member_trainers_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`),
  ADD CONSTRAINT `member_trainers_ibfk_2` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`plan_id`);

--
-- Constraints for table `trainer_login`
--
ALTER TABLE `trainer_login`
  ADD CONSTRAINT `trainer_login_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`) ON DELETE CASCADE;

--
-- Constraints for table `trainer_salary`
--
ALTER TABLE `trainer_salary`
  ADD CONSTRAINT `trainer_salary_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
