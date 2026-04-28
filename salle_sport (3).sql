-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 08, 2024 at 02:06 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `salle_sport`
--

-- --------------------------------------------------------

--
-- Table structure for table `creneaux`
--

CREATE TABLE `creneaux` (
  `creneaux_id` int NOT NULL,
  `date` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `statut` enum('disponible','réservé') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'disponible',
  `disponible` tinyint(1) NOT NULL DEFAULT '1',
  `user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `creneaux`
--

INSERT INTO `creneaux` (`creneaux_id`, `date`, `heure_debut`, `heure_fin`, `statut`, `disponible`, `user_id`) VALUES
(26, '2024-12-10', '13:00:00', '14:30:00', 'réservé', 1, 16),
(27, '2024-12-10', '14:00:00', '15:00:00', 'réservé', 1, 13),
(28, '2024-12-10', '15:00:00', '16:00:00', 'disponible', 1, NULL),
(29, '2024-12-10', '16:00:00', '17:30:00', 'disponible', 1, NULL),
(30, '2024-12-10', '17:00:00', '18:00:00', 'disponible', 1, NULL),
(31, '2024-12-11', '09:00:00', '10:00:00', 'disponible', 1, NULL),
(32, '2024-12-11', '10:00:00', '11:00:00', 'disponible', 1, NULL),
(33, '2024-12-11', '11:00:00', '12:00:00', 'disponible', 1, NULL),
(34, '2024-12-11', '13:00:00', '14:00:00', 'disponible', 1, NULL),
(35, '2024-12-11', '14:00:00', '15:00:00', 'disponible', 1, NULL),
(36, '2024-12-11', '15:00:00', '16:00:00', 'disponible', 1, NULL),
(37, '2024-12-11', '16:00:00', '17:00:00', 'disponible', 1, NULL),
(38, '2024-12-11', '17:00:00', '18:00:00', 'disponible', 1, NULL),
(39, '2024-12-12', '09:00:00', '10:00:00', 'disponible', 1, NULL),
(40, '2024-12-12', '10:00:00', '11:00:00', 'disponible', 1, NULL),
(41, '2024-12-12', '11:00:00', '12:00:00', 'disponible', 1, NULL),
(42, '2024-12-12', '13:00:00', '14:00:00', 'disponible', 1, NULL),
(43, '2024-12-12', '14:00:00', '15:00:00', 'disponible', 1, NULL),
(44, '2024-12-12', '15:00:00', '16:00:00', 'disponible', 1, NULL),
(45, '2024-12-12', '16:00:00', '17:30:00', 'disponible', 1, NULL),
(47, '2024-12-13', '09:00:00', '10:30:00', 'disponible', 1, NULL),
(49, '2024-12-14', '09:00:00', '10:30:00', 'réservé', 1, 13),
(50, '2024-12-15', '10:00:00', '11:30:00', 'disponible', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `sujet` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `message` text NOT NULL,
  `date_envoi` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `name`, `email`, `sujet`, `message`, `date_envoi`) VALUES
(1, 'Attrari', 'issam.attrari@example.com', 'Demande d\'infos', 'Je souhaite avoir plus d\'infos sur les abonnements !', '2024-11-27 13:34:09');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservations_id` int NOT NULL,
  `user_id` int NOT NULL,
  `creneaux_id` int NOT NULL,
  `reservation_status` enum('à venir','effectué','annulé') DEFAULT 'à venir',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `disponible` tinyint(1) NOT NULL DEFAULT '0',
  `total_reservations` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `user_id` int NOT NULL,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `date_naissance` date NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `telephone` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `utilisateurs`
--

INSERT INTO `utilisateurs` (`user_id`, `nom`, `prenom`, `date_naissance`, `adresse`, `telephone`, `email`, `password`, `is_admin`) VALUES
(10, 'Attrari', 'Issam', '2004-05-20', '12 rue du parc', '06 14 18 19 21', 'issam.attrari@example.com', '$2y$10$dRLKIdhSM0UW9mKQr4Az1ekS69B//BrK.Aos4FYn/kmXLAV2y8BTS', 0),
(13, 'Durand', 'Franck', '1985-04-15', '15 rue de la forêt', '06 15 74 75 19', 'franck.durand@example.com', '$2y$10$G4WgXrz8Eq/AFoQ7RDR6iuwGwyB4/8GXuFLuoHX5d/StJ79aGAkr2', 0),
(14, 'Labbé', 'Noé', '2005-01-29', '177 All. Clémentine Deman, 59000 Lille', '07 69 68 71 72', 'noe.labbe@lacatholille.fr', '$2y$10$GMuNEZwupQ.dXb3zC403H.Og5C8KLWQMMG/PV3D8AJb7iEdUHseIO', 1),
(16, 'Roussel--Cousin', 'Léo', '2002-05-20', '18 rue du lac', '07 14 15 85 94', 'leo.roussel@example.com', '$2y$10$iqupOoySgxOApodlsDKDOuOkd5d3w8m4UhMfg8xjvqit6LP/.K3LK', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `creneaux`
--
ALTER TABLE `creneaux`
  ADD PRIMARY KEY (`creneaux_id`),
  ADD KEY `fk_user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservations_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `creneaux_id` (`creneaux_id`);

--
-- Indexes for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `creneaux`
--
ALTER TABLE `creneaux`
  MODIFY `creneaux_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservations_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `creneaux`
--
ALTER TABLE `creneaux`
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `utilisateurs` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`creneaux_id`) REFERENCES `creneaux` (`creneaux_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
