-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23, 2026 at 03:57 PM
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
-- Database: `hospital_management_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `date` date NOT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `email`, `phone`, `date`, `message`) VALUES
(11, 'GAURI BERAD', 'gaurivberad@gmail.com', '08010992989', '2022-07-08', 'Fever'),
(12, 'Vansh', 'gaurivberad@gmail.com', '08010992989', '2023-07-04', 'Cold'),
(13, 'ABHILASHA ', 'abhilasha@gmail.com', '528962522', '2024-03-06', 'headache'),
(14, 'Maya Patel', 'maya@gmail.com', '6284108776', '2020-06-24', 'jaundice'),
(15, 'GAURI BERAD', 'gaurivberad@gmail.com', '08010992989', '0003-03-05', 'thf'),
(16, 'GAURI BERAD', 'gaurivberad@gmail.com', '08010992989', '0066-05-08', 'rth'),
(17, 'GAURI BERAD', 'gaurivberad@gmail.com', '08010992989', '0002-06-05', 'ycfv'),
(18, 'GAURI BERAD', 'gaurivberad@gmail.com', '08010992989', '2027-06-09', 'fever');

-- --------------------------------------------------------

--
-- Table structure for table `diagnostic_services`
--

CREATE TABLE `diagnostic_services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diagnostic_services`
--

INSERT INTO `diagnostic_services` (`id`, `service_name`, `description`, `price`) VALUES
(1, 'Blood Test', 'Basic blood test including CBC and sugar levels', 500.00),
(2, 'X-Ray', 'Chest and other body X-rays', 1200.00),
(3, 'MRI Scan', 'Magnetic Resonance Imaging of internal organs', 5000.00),
(4, 'CT Scan', 'Computed Tomography scan for detailed imaging', 4000.00),
(5, 'Ultrasound', 'Ultrasound imaging of abdomen and pelvis', 1500.00);

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` int(11) NOT NULL,
  `facility_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `facility_name`, `description`) VALUES
(1, '24/7 Emergency Services', 'Round-the-clock emergency care with dedicated staff and ambulance support.'),
(2, 'ICU & Critical Care', 'Advanced Intensive Care Unit with modern monitoring and ventilator systems.'),
(3, 'Operation Theaters', 'State-of-the-art modular operation theaters for all major surgeries.'),
(4, 'Pharmacy', 'In-house pharmacy open 24/7 with all essential medicines available.'),
(5, 'Laboratory Services', 'Fully equipped lab offering pathology, biochemistry, and radiology tests.'),
(6, 'Radiology & Imaging', 'Digital X-ray, CT Scan, MRI, and Ultrasound facilities.'),
(7, 'Blood Bank', 'Safe and certified blood bank available within the hospital.'),
(8, 'Cafeteria', 'Healthy meals and snacks for patients, visitors, and staff.'),
(9, 'Parking Facility', 'Spacious parking area for patients and visitors.'),
(10, 'Physiotherapy & Rehabilitation', 'Dedicated physiotherapy center for recovery and wellness.');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `room_no` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `age`, `gender`, `phone`, `address`, `room_no`) VALUES
(1, 'Ramesh Kumar', 45, 'Male', '9876543210', 'Pune, Maharashtra', 101),
(2, 'Sneha Sharma', 32, 'Female', '9123456780', 'Nagpur, Maharashtra', 102),
(3, 'Arjun Mehta', 28, 'Male', '9988776655', 'Mumbai, Maharashtra', 103),
(4, 'Priya Verma', 37, 'Female', '9765432109', 'Nashik, Maharashtra', 104),
(5, 'Amit Patil', 52, 'Male', '9090909090', 'Kolhapur, Maharashtra', 105);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_type` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `room_no` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_type`, `description`, `price_per_day`, `room_no`) VALUES
(1, 'General Ward', 'Shared ward with basic facilities.', 1000.00, 101),
(2, 'Semi-Private Room', 'Room shared between two patients with privacy partition.', 2500.00, 102),
(3, 'Private Room', 'Single patient room with attached bathroom and TV.', 4000.00, 103),
(4, 'Deluxe Room', 'Spacious private room with sofa bed for attendant and premium facilities.', 6500.00, 104),
(5, 'ICU', 'Intensive Care Unit with advanced monitoring and life support systems.', 12000.00, 105),
(6, 'NICU', 'Neonatal Intensive Care Unit for newborns requiring special care.', 15000.00, 106),
(7, 'Day Care Room', 'Room for short stay procedures or observation.', 2000.00, 107),
(8, 'Maternity Room', 'Specialized room with mother and baby care facilities.', 5000.00, 108),
(9, 'VIP Suite', 'Luxury suite with personalized services and attendant facilities.', 20000.00, 109);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `designation`, `department`, `contact`) VALUES
(1, 'Dr. Ramesh Sharma', 'Senior Cardiologist', 'Cardiology', '9876543210'),
(2, 'Dr. Priya Mehta', 'Gynecologist', 'Gynecology', '9876543220'),
(3, 'Dr. Anil Verma', 'Orthopedic Surgeon', 'Orthopedics', '9876543230'),
(4, 'Dr. Neha Kapoor', 'Pediatrician', 'Pediatrics', '9876543240'),
(5, 'Dr. Suresh Iyer', 'Neurologist', 'Neurology', '9876543250'),
(6, 'Nurse Kavita Joshi', 'Head Nurse', 'ICU', '9876543260'),
(7, 'Nurse Rohit Singh', 'Staff Nurse', 'General Ward', '9876543270'),
(8, 'Mr. Arvind Gupta', 'Lab Technician', 'Diagnostics', '9876543280'),
(9, 'Ms. Sneha Desai', 'Pharmacist', 'Pharmacy', '9876543290'),
(10, 'Mr. Rajesh Yadav', 'Receptionist', 'Front Desk', '9876543300');

-- --------------------------------------------------------

--
-- Table structure for table `wellness_packages`
--

CREATE TABLE `wellness_packages` (
  `id` int(11) NOT NULL,
  `package_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wellness_packages`
--

INSERT INTO `wellness_packages` (`id`, `package_name`, `description`, `price`) VALUES
(1, 'Full Body Checkup', 'Includes blood tests, X-ray, ECG, and consultation.', 2999.00),
(2, 'Women Health Package', 'Specialized tests for women’s wellness.', 3499.00),
(3, 'Senior Citizen Package', 'Tailored health checkup for senior citizens.', 3999.00),
(4, 'Diabetes Care Package', 'Includes fasting blood sugar, HbA1c, kidney function tests, and doctor consultation.', 2499.00),
(5, 'Heart Health Package', 'ECG, cholesterol profile, stress test, and cardiology consultation.', 3999.00),
(6, 'Liver Function Package', 'Complete liver profile tests with specialist advice.', 1999.00),
(7, 'Kidney Care Package', 'Includes kidney function test, urine analysis, and nephrology consultation.', 2299.00),
(8, 'Child Health Package', 'Basic tests for children including hemogram, vitamin levels, and pediatrician consultation.', 1799.00),
(9, 'Thyroid Wellness Package', 'TSH, T3, T4, and doctor consultation.', 1499.00),
(10, 'Corporate Health Checkup', 'Full body checkup designed for working professionals.', 4599.00),
(11, 'Weight Management Package', 'Includes BMI, thyroid profile, dietician counseling, and fitness advice.', 2999.00),
(12, 'Pregnancy Care Package', 'Includes ultrasound, blood sugar, urine test, and gynecology consultation.', 5499.00),
(13, 'Senior Couple Package', 'Special package for elderly couples with heart, kidney, and bone health tests.', 6999.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diagnostic_services`
--
ALTER TABLE `diagnostic_services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_no` (`room_no`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wellness_packages`
--
ALTER TABLE `wellness_packages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `diagnostic_services`
--
ALTER TABLE `diagnostic_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `wellness_packages`
--
ALTER TABLE `wellness_packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
