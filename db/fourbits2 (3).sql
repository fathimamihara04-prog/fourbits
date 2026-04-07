-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 01, 2025 at 07:55 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fourbits2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `department` int(11) NOT NULL,
  `email` int(11) NOT NULL,
  `address` int(11) NOT NULL,
  `phone` int(11) NOT NULL,
  `target_type` int(11) NOT NULL,
  `target_id` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `assessment`
--

CREATE TABLE `assessment` (
  `id` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  `skill` varchar(50) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `assessment`
--

INSERT INTO `assessment` (`id`, `title`, `description`, `skill`, `date`) VALUES
(1, 'Dance Test', '..............................................................................', 'Dancing', '2025-08-31'),
(2, 'Singing', '######################################################################', 'Singing', '2025-09-02'),
(3, 'ertyu', 'wert', 'rt', '2025-08-29'),
(4, 'Coding', '...............................', 'Python', '2025-09-04'),
(5, '***', '^^^^^^^^^', '**', '2025-09-17'),
(6, 'Coding Test', '>>>>>>>>>>>', 'Analytcal & Logical Skill', '7654-08-09'),
(7, '#####', '#######', 'Dancing', '2025-09-18'),
(8, 'Boxing Test', '## ######## #### ###', 'Boxing', '2025-10-02');

-- --------------------------------------------------------

--
-- Table structure for table `assessmentreg`
--

CREATE TABLE `assessmentreg` (
  `id` int(11) NOT NULL,
  `assessment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `assessmentreg`
--

INSERT INTO `assessmentreg` (`id`, `assessment_id`, `student_id`, `status`) VALUES
(3, 1, 3, 'Mentor'),
(5, 2, 3, 'Mentor'),
(8, 2, 4, 'Rejected'),
(9, 4, 6, 'Mentor'),
(10, 5, 3, 'Rejected'),
(11, 6, 7, 'Mentor'),
(12, 6, 4, 'Rejected'),
(13, 7, 7, 'Mentor'),
(14, 6, 8, 'Rejected'),
(15, 8, 8, 'Mentor');

-- --------------------------------------------------------

--
-- Table structure for table `certificate`
--

CREATE TABLE `certificate` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `certificate`
--

INSERT INTO `certificate` (`id`, `student_id`, `session_id`, `file_path`, `uploaded_on`) VALUES
(1, 3, 14, 'uploads/certificates/1756881154_pexels-rileyfranzke-1822838.jpg', '2025-09-03 06:32:34'),
(2, 3, 17, 'uploads/certificates/1756900062_1756881154_pexels-rileyfranzke-1822838.jpg', '2025-09-03 11:47:42'),
(3, 4, 18, 'uploads/certificates/1758013843_Screenshot 2025-05-03 154659.png', '2025-09-16 09:10:43'),
(4, 4, 19, 'uploads/certificates/1758099189_1756881154_pexels-rileyfranzke-1822838 (1).jpg', '2025-09-17 08:53:09'),
(5, 3, 22, 'uploads/certificates/1759297941_close-up-athlete-playing-soccer.jpg', '2025-10-01 05:52:21');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `student_id` int(100) NOT NULL,
  `session_id` int(100) NOT NULL,
  `comment` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `student_id`, `session_id`, `comment`, `submitted_at`) VALUES
(1, 4, 18, 'good', '2025-09-16 09:42:53'),
(2, 3, 17, 'Bad Session', '2025-09-16 10:16:49'),
(3, 4, 18, '#######', '2025-09-17 08:51:53'),
(4, 3, 22, 'Bad ...', '2025-10-01 05:48:36');

-- --------------------------------------------------------

--
-- Table structure for table `hod`
--

CREATE TABLE `hod` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `department` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hod`
--

INSERT INTO `hod` (`id`, `name`, `department`, `email`) VALUES
(1, 'HOD1', 'BSC CS', 'ho@mail.com'),
(2, 'HOD2', 'BCA', 'ho2@mail.com'),
(3, 'HOD3', 'BBA', 'ho3@mail.com'),
(4, 'HOD4', 'BSC CF', 'ho4@mail.com'),
(5, 'HOD5', 'BA', 'ho5@mail.com'),
(6, 'hu', 'B.COM', 'hu@mail.com'),
(7, 'zz', 'BB...', 'zz@mail.com'),
(8, 'ggg', 'BCA', 'gg@mail.com'),
(9, 'll', 'CSE', 'll@mail.com');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `userid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`, `status`, `user_type`, `userid`) VALUES
(0, 'admin', 'admin', 'active', 'admin', 0),
(2, 'cc@mail.com', 'Cc@12345', 'active', 'student', 3),
(4, 'ho@mail.com', 'Ho@12345', 'active', 'hod', 1),
(5, 'ho2@mail.com', 'Ho2@12345', 'active', 'hod', 2),
(6, 'ho3@mail.com', 'Ho@12345', 'active', 'hod', 3),
(7, 'ho4@mail.com', 'Ho@12345', 'active', 'hod', 4),
(8, 'aa@mail.com', 'Aa@12345', 'active', 'student', 4),
(9, 'dd@mail.com', 'Dd@1234', 'active', 'student', 5),
(10, 'ho5@mail.com', 'Ho5@12345', 'active', 'hod', 5),
(11, 'ff@mail.com', 'Ff@12345', 'active', 'student', 6),
(12, 'hu@mail.com', 'Hu@12345', 'active', 'hod', 6),
(13, 'yy@mail.com', 'Yy@12345', 'active', 'student', 7),
(14, 'zz@mail.com', 'Zz@12345', 'active', 'hod', 7),
(15, 'gg@mail.com', 'Gg@12345', 'active', 'hod', 8),
(16, 'kk@mail.com', 'Kk@12345', 'active', 'student', 8),
(17, 'll@mail.com', 'Ll@12345', 'active', 'hod', 9);

-- --------------------------------------------------------

--
-- Table structure for table `mentor`
--

CREATE TABLE `mentor` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `assessment_id` int(11) NOT NULL,
  `skill` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mentor`
--

INSERT INTO `mentor` (`id`, `student_id`, `assessment_id`, `skill`, `created_at`) VALUES
(1, 3, 2, 'Singing', '2025-09-02 05:01:01'),
(2, 3, 1, 'Dancing', '2025-09-02 05:02:24'),
(3, 6, 4, 'Python', '2025-09-03 11:35:00'),
(4, 7, 6, 'Analytcal & Logical Skill', '2025-09-16 09:02:31'),
(5, 7, 7, 'Dancing', '2025-09-17 08:50:35'),
(6, 8, 8, 'Boxing', '2025-10-01 05:43:06');

-- --------------------------------------------------------

--
-- Table structure for table `session`
--

CREATE TABLE `session` (
  `id` int(11) NOT NULL,
  `mentor_id` int(11) NOT NULL,
  `skill` varchar(100) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `start_date` date NOT NULL,
  `student_count` int(11) NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'Accepting Application'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `session`
--

INSERT INTO `session` (`id`, `mentor_id`, `skill`, `title`, `description`, `start_date`, `student_count`, `status`) VALUES
(13, 2, 'Dancing', 'ddddddddddd', 'dddddddddd', '2025-09-18', 5, 'Accepting Applications'),
(14, 1, 'Singing', 'sssssssssss', 'ssssssssssssss', '2025-09-19', 1, 'Accepting Applications'),
(16, 1, 'Singing', 'wwwwwww', 'wwwrrrrrrrrrrrrrreeeeeeeeeeeee', '2025-09-01', 2, 'Accepting Applications'),
(17, 3, 'Python', 'Py Code', '.,.,.,.,.,.,,................,.,.,.,.,..,.,', '2025-09-17', 1, 'Accepting Applications'),
(18, 4, 'Analytcal & Logical Skill', 'Coding', '____________', '2025-09-17', 2, 'Accepting Applications'),
(19, 4, 'Analytcal & Logical Skill', '........', '##', '2025-09-18', 6, 'Accepting Applications'),
(20, 1, 'Singing', 'Singing....', '##########', '2025-10-03', 1, 'Accepting Applications'),
(21, 4, 'Analytcal & Logical Skill', 'Java Coding', '##########', '2025-10-02', 1, 'Accepting Applications'),
(22, 6, 'Boxing', 'Boxing Camp', '🥊', '2025-10-02', 1, 'Accepting Applications');

-- --------------------------------------------------------

--
-- Table structure for table `session_applications`
--

CREATE TABLE `session_applications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `applied_on` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Registered'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `session_applications`
--

INSERT INTO `session_applications` (`id`, `student_id`, `session_id`, `applied_on`, `status`) VALUES
(1, 3, 13, '2025-09-02 12:38:11', 'Registered'),
(2, 3, 14, '2025-09-02 15:18:40', 'Completed'),
(3, 3, 17, '2025-09-03 17:07:09', 'Completed'),
(4, 7, 13, '2025-09-16 14:33:27', 'Registered'),
(5, 4, 18, '2025-09-16 14:36:59', 'Completed'),
(6, 4, 19, '2025-09-17 14:21:14', 'Completed'),
(7, 4, 21, '2025-10-01 10:03:08', 'Registered'),
(8, 8, 20, '2025-10-01 11:12:11', 'Registered'),
(9, 3, 22, '2025-10-01 11:16:10', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `skill point`
--

CREATE TABLE `skill point` (
  `id` int(11) NOT NULL,
  `mentor_id` int(100) NOT NULL,
  `ponts_earned` varchar(255) NOT NULL,
  `points_used` int(11) NOT NULL,
  `balance` int(11) NOT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `sem` int(11) NOT NULL,
  `reg_no` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `point` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `name`, `email`, `sem`, `reg_no`, `department`, `phone`, `point`) VALUES
(3, 'cc', 'cc@mail.com', 2, 'AB12DD', 'bba', 9876543210, 30),
(4, 'aa', 'aa@mail.com', 2, '234567', 'sdfg', 9876543210, NULL),
(5, 'dd', 'dd@mail.com', 7, '12CD3322', 'BBA', 9876543210, NULL),
(6, 'ff', 'ff@mail.com', 5, 'AS22E33', 'BSC', 9876543210, 10),
(7, 'yy', 'yy@mail.com', 7, '11IG2020', 'BSC CS', 9876543211, 20),
(8, 'kk', 'kk@mail.com', 3, 'IG23CS033', 'Computer Science', 8765434568, 10);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assessment`
--
ALTER TABLE `assessment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assessmentreg`
--
ALTER TABLE `assessmentreg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificate`
--
ALTER TABLE `certificate`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_certificate_student` (`student_id`),
  ADD KEY `fk_certificate_session` (`session_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hod`
--
ALTER TABLE `hod`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mentor`
--
ALTER TABLE `mentor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `session`
--
ALTER TABLE `session`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mentor_id` (`mentor_id`,`skill`,`title`,`start_date`);

--
-- Indexes for table `session_applications`
--
ALTER TABLE `session_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_student` (`student_id`),
  ADD KEY `fk_session` (`session_id`);

--
-- Indexes for table `skill point`
--
ALTER TABLE `skill point`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assessment`
--
ALTER TABLE `assessment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `assessmentreg`
--
ALTER TABLE `assessmentreg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `certificate`
--
ALTER TABLE `certificate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hod`
--
ALTER TABLE `hod`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `mentor`
--
ALTER TABLE `mentor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `session`
--
ALTER TABLE `session`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `session_applications`
--
ALTER TABLE `session_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `skill point`
--
ALTER TABLE `skill point`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `certificate`
--
ALTER TABLE `certificate`
  ADD CONSTRAINT `fk_certificate_session` FOREIGN KEY (`session_id`) REFERENCES `session` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_certificate_student` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `session`
--
ALTER TABLE `session`
  ADD CONSTRAINT `session_ibfk_1` FOREIGN KEY (`mentor_id`) REFERENCES `mentor` (`id`);

--
-- Constraints for table `session_applications`
--
ALTER TABLE `session_applications`
  ADD CONSTRAINT `fk_session` FOREIGN KEY (`session_id`) REFERENCES `session` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_student` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
