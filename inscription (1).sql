-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 08:36 PM
-- Server version: 8.0.44
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inscription`
--
CREATE DATABASE IF NOT EXISTS `inscription` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `inscription`;

-- --------------------------------------------------------

--
-- Table structure for table `departements`
--

CREATE TABLE `departements` (
  `id` int UNSIGNED NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prefixe` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departements`
--

INSERT INTO `departements` (`id`, `nom`, `code`, `prefixe`) VALUES
(1, 'Informatique', 'INFO', 30),
(2, 'Théologie', 'THEO', 10),
(3, 'GESTION', 'GEST', 20);

-- --------------------------------------------------------

--
-- Table structure for table `inscriptions`
--

CREATE TABLE `inscriptions` (
  `id` int UNSIGNED NOT NULL,
  `student_id` mediumint UNSIGNED NOT NULL,
  `annee_academique` char(9) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('inscription','reinscription') COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` enum('en_attente','validee','refusee') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inscriptions`
--

INSERT INTO `inscriptions` (`id`, `student_id`, `annee_academique`, `type`, `statut`) VALUES
(25, 30000, '2026-2027', 'inscription', 'validee'),
(26, 30001, '2026-2027', 'inscription', 'validee'),
(27, 30002, '2026-2027', 'inscription', 'en_attente'),
(28, 30003, '2026-2027', 'inscription', 'en_attente'),
(29, 30004, '2026-2027', 'inscription', 'en_attente'),
(30, 30005, '2026-2027', 'inscription', 'en_attente'),
(31, 30006, '2026-2027', 'inscription', 'en_attente'),
(32, 30007, '2026-2027', 'inscription', 'en_attente'),
(33, 30008, '2026-2027', 'inscription', 'en_attente'),
(34, 10000, '2026-2027', 'inscription', 'en_attente'),
(35, 10001, '2026-2027', 'inscription', 'en_attente'),
(36, 10002, '2026-2027', 'inscription', 'en_attente'),
(37, 10003, '2026-2027', 'inscription', 'en_attente'),
(38, 10004, '2026-2027', 'inscription', 'en_attente'),
(39, 10005, '2026-2027', 'inscription', 'en_attente'),
(40, 10006, '2026-2027', 'inscription', 'en_attente'),
(41, 20000, '2026-2027', 'inscription', 'en_attente'),
(42, 20001, '2026-2027', 'inscription', 'en_attente'),
(43, 20002, '2026-2027', 'inscription', 'en_attente'),
(44, 20003, '2026-2027', 'inscription', 'en_attente'),
(45, 20004, '2026-2027', 'inscription', 'en_attente'),
(46, 20005, '2026-2027', 'inscription', 'en_attente'),
(47, 20006, '2026-2027', 'inscription', 'en_attente');

-- --------------------------------------------------------

--
-- Table structure for table `parcours`
--

CREATE TABLE `parcours` (
  `id` int UNSIGNED NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departement_id` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parcours`
--

INSERT INTO `parcours` (`id`, `nom`, `departement_id`) VALUES
(1, 'Développement web et mobile', 1),
(2, 'Réseaux et systèmes', 1),
(3, 'Théologie pastorale', 2),
(4, 'Théologie biblique', 2),
(5, 'Management', 3),
(6, 'Finance et Comptabilité', 3);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` mediumint UNSIGNED NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_naissance` date NOT NULL,
  `sexe` enum('M','F') COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departement_id` int UNSIGNED NOT NULL,
  `parcours_id` int UNSIGNED NOT NULL,
  `photo` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` enum('actif','archive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'actif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ville` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `nom`, `prenom`, `date_naissance`, `sexe`, `email`, `telephone`, `departement_id`, `parcours_id`, `photo`, `statut`, `created_at`, `ville`) VALUES
(10000, 'RAKOTOARISOA', 'Onja', '2003-04-14', 'F', 'demo.etudiant.08@example.test', '000000008', 2, 3, 'a48dac552d4ff501.jpg', 'actif', '2026-12-10 14:03:59', 'Antananarivo'),
(10001, 'RABENJAMINA', 'Toky', '2004-08-03', 'M', 'demo.etudiant.09@example.test', '000000009', 2, 4, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(10002, 'RAVAOARISOA', 'Fara', '2002-12-21', 'F', 'demo.etudiant.10@example.test', '000000010', 2, 3, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(10003, 'ANDRIANARIVO', 'Tovo', '2003-05-30', 'M', 'demo.etudiant.11@example.test', '000000011', 2, 4, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(10004, 'RAMANANTSOA', 'Hasina', '2004-10-11', 'F', 'demo.etudiant.12@example.test', '000000012', 2, 3, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(10005, 'RASAMIMANANA', 'Hanta', '2002-02-09', 'F', 'demo.etudiant.13@example.test', '000000013', 2, 4, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(10006, 'RAZAFINDRABE', 'Mamy', '2005-01-25', 'M', 'demo.etudiant.14@example.test', '000000014', 2, 3, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(20000, 'RABEARISOA', 'Tahina', '2003-06-02', 'M', 'demo.etudiant.15@example.test', '000000015', 3, 5, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(20001, 'RAKOTOZAFY', 'Voahirana', '2004-09-17', 'F', 'demo.etudiant.16@example.test', '000000016', 3, 6, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(20002, 'ANDRIANASOLO', 'Harena', '2002-04-26', 'M', 'demo.etudiant.17@example.test', '000000017', 3, 5, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(20003, 'RANDRIANARISOA', 'Hanitra', '2003-12-07', 'F', 'demo.etudiant.18@example.test', '000000018', 3, 6, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(20004, 'RABENIRINA', 'Mialy', '2004-02-18', 'F', 'demo.etudiant.19@example.test', '000000019', 3, 5, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(20005, 'RANARISON', 'Haja', '2002-08-29', 'M', 'demo.etudiant.20@example.test', '000000020', 3, 6, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(20006, 'TSIKINIAINA', 'Nandianina', '2008-01-01', 'M', 'tsiky@gmail.com', '0384158957', 3, 6, 'f92d77528cbf4cba.jpg', 'actif', '2026-12-10 14:45:29', NULL),
(20007, 'RAKOTO', 'Hery', '2003-12-20', 'M', 'hery@gmail.com', '0321547896', 3, 6, 'a641b2229fc7657b.jpg', 'actif', '2026-12-10 20:27:19', 'Moramanga'),
(30000, 'LAMA', 'Velonandro Aro Saidi', '2008-01-09', 'F', 'lama.vel@zurcher.edu.mg', '0347847986', 1, 1, 'e897fac00d5bb597.jpg', 'actif', '2026-12-09 13:15:25', NULL),
(30001, 'ANDRY', 'Fitiavana', '2005-02-26', 'M', 'andry.fit@zurcher.edu.mg', '0384158957', 1, 2, '26451cc2b7b1d790.png', 'actif', '2026-12-09 20:50:44', NULL),
(30002, 'RASOLO', 'Aina', '2004-03-12', 'F', 'demo.etudiant.01@example.test', '000000001', 1, 1, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(30003, 'RAKOTO', 'Miora', '2003-07-24', 'F', 'demo.etudiant.02@example.test', '000000002', 1, 2, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(30004, 'RANDRIAMAHERY', 'Tiana', '2002-11-05', 'M', 'demo.etudiant.03@example.test', '000000003', 1, 1, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(30005, 'RAZAFINDRAKOTO', 'Hery', '2004-01-19', 'M', 'demo.etudiant.04@example.test', '000000004', 1, 2, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(30006, 'ANDRIAMBOLOLONA', 'Fanja', '2003-09-08', 'F', 'demo.etudiant.05@example.test', '000000005', 1, 1, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(30007, 'RAKOTOMALALA', 'Lova', '2002-06-16', 'M', 'demo.etudiant.06@example.test', '000000006', 1, 2, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(30008, 'RANAIVO', 'Soa', '2005-02-27', 'F', 'demo.etudiant.07@example.test', '000000007', 1, 1, NULL, 'actif', '2026-12-10 14:03:59', NULL),
(30009, 'RANDRIA', 'Niaina', '2006-11-21', 'M', 'niaina@gmail.com', '0332125425', 1, 2, 'fdda5ac1e628d0d5.jpg', 'actif', '2026-12-10 20:29:21', 'Antananarivo');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','secretaire') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'secretaire',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `photo` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nom`, `email`, `mot_de_passe`, `role`, `created_at`, `photo`) VALUES
(3, 'LAMA Aro', 'lama.vel@zurcher.edu.mg', '$2y$10$LGdhqu.1DhgvquOQQH1Cqe/YP9RaBohI77f4LOC9WaoJTFLxiJl7G', 'admin', '2026-12-09 03:40:40', 'a0daf7afe8918849.jpg'),
(6, 'ANDRY', 'fitiavanaandry7@gmail.com', '$2y$10$LL4JAnS.HvtI4aeuz1QlkO5jQ1miYR4UMHOk7nlHajGeyErI4Qbi2', 'secretaire', '2026-12-10 13:49:49', 'ebec3d409c55af13.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `departements`
--
ALTER TABLE `departements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`),
  ADD UNIQUE KEY `prefixe` (`prefixe`);

--
-- Indexes for table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`annee_academique`);

--
-- Indexes for table `parcours`
--
ALTER TABLE `parcours`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departement_id` (`departement_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `departement_id` (`departement_id`),
  ADD KEY `parcours_id` (`parcours_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `departements`
--
ALTER TABLE `departements`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inscriptions`
--
ALTER TABLE `inscriptions`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `parcours`
--
ALTER TABLE `parcours`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD CONSTRAINT `inscriptions_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `parcours`
--
ALTER TABLE `parcours`
  ADD CONSTRAINT `parcours_ibfk_1` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`parcours_id`) REFERENCES `parcours` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
