-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 22 mai 2026 à 07:44
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `rentcar`
--

-- --------------------------------------------------------

--
-- Structure de la table `equipment`
--

DROP TABLE IF EXISTS `equipment`;
CREATE TABLE IF NOT EXISTS `equipment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `equipment`
--

INSERT INTO `equipment` (`id`, `name`) VALUES
(2, 'Bluetooth'),
(4, 'Caméra de recul'),
(1, 'GPS'),
(3, 'Sièges chauffants'),
(5, 'Toit ouvrant');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

DROP TABLE IF EXISTS `reservation`;
CREATE TABLE IF NOT EXISTS `reservation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `vehicle_id` int NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `vehicle_id` (`vehicle_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id`, `user_id`, `vehicle_id`, `start_date`, `end_date`, `total_price`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-06-01', '2026-06-04', 120.00, 'confirmed', '2026-05-20 08:07:06', '2026-05-20 08:07:06'),
(2, 2, 1, '2026-06-10', '2026-06-13', 120.00, 'pending', '2026-05-20 08:07:06', '2026-05-20 08:07:06'),
(3, 1, 2, '2026-06-05', '2026-06-10', 325.00, 'confirmed', '2026-05-20 08:07:06', '2026-05-20 08:07:06'),
(4, 1, 6, '2026-05-19', '2026-05-20', 95.00, 'pending', '2026-05-20 08:10:20', '2026-05-20 08:10:20'),
(5, 1, 6, '2026-05-20', '2026-05-27', 665.00, 'pending', '2026-05-20 08:10:36', '2026-05-20 08:10:36'),
(6, 1, 6, '2026-05-27', '2026-05-28', 95.00, 'pending', '2026-05-20 08:14:05', '2026-05-20 08:14:05'),
(7, 1, 7, '2026-05-24', '2026-05-30', 300.00, 'pending', '2026-05-20 08:27:23', '2026-05-20 08:27:23'),
(8, 1, 2, '2026-05-21', '2026-05-30', 585.00, 'pending', '2026-05-22 07:39:53', '2026-05-22 07:39:53');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `is_admin`, `created_at`, `updated_at`) VALUES
(1, 'Alice Dupont', 'alice@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 0, '2026-05-20 08:07:06', '2026-05-20 08:07:06'),
(2, 'Bob Martin', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 0, '2026-05-20 08:07:06', '2026-05-20 08:07:06');

-- --------------------------------------------------------

--
-- Structure de la table `vehicle`
--

DROP TABLE IF EXISTS `vehicle`;
CREATE TABLE IF NOT EXISTS `vehicle` (
  `id` int NOT NULL AUTO_INCREMENT,
  `brand` varchar(80) NOT NULL,
  `model` varchar(80) NOT NULL,
  `year` year NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `doors` tinyint NOT NULL,
  `fuel_type` enum('essence','diesel','électrique','hybride') NOT NULL,
  `air_conditioning` tinyint(1) NOT NULL DEFAULT '0',
  `seats` tinyint NOT NULL,
  `transmission` enum('manuelle','automatique') NOT NULL,
  `vehicle_type_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `vehicle_type_id` (`vehicle_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `vehicle`
--

INSERT INTO `vehicle` (`id`, `brand`, `model`, `year`, `price_per_day`, `image_url`, `doors`, `fuel_type`, `air_conditioning`, `seats`, `transmission`, `vehicle_type_id`, `created_at`, `updated_at`) VALUES
(1, 'Toyota', 'Corolla', '2021', 40.00, 'assets/toyota_corolla_1.webp', 4, 'essence', 1, 5, 'automatique', 1, '2026-05-20 08:07:06', '2026-05-22 07:20:26'),
(2, 'Honda', 'Odyssey', '2022', 65.00, 'assets/honda_odyssey_1.webp', 5, 'essence', 1, 7, 'automatique', 2, '2026-05-20 08:07:06', '2026-05-22 07:20:52'),
(3, 'Jeep', 'Wrangler', '2023', 80.00, 'assets/jeep_wrangler_1.webp', 3, 'diesel', 1, 5, 'manuelle', 3, '2026-05-20 08:07:06', '2026-05-22 07:20:56'),
(4, 'Mazda', 'CX-5', '2022', 55.00, 'assets/mazda_cx5_1.webp', 5, 'essence', 1, 5, 'automatique', 4, '2026-05-20 08:07:06', '2026-05-22 07:20:59'),
(5, 'Ford', 'F-150', '2021', 75.00, 'assets/ford_f150_1.webp', 4, 'diesel', 1, 5, 'automatique', 5, '2026-05-20 08:07:06', '2026-05-22 07:21:08'),
(6, 'BMW', '4 Series Cabriolet', '2023', 95.00, 'assets/bmw_4series_cab_1.webp', 2, 'essence', 1, 4, 'automatique', 6, '2026-05-20 08:07:06', '2026-05-22 07:21:11'),
(7, 'Hyundai', 'Tucson', '2022', 50.00, 'assets/hyundai_tucson_1.webp', 5, 'hybride', 1, 5, 'automatique', 4, '2026-05-20 08:07:06', '2026-05-22 07:21:15'),
(8, 'Mercedes', 'E-Class', '2023', 90.00, 'assets/mercedes_eclass_1.webp', 4, 'diesel', 1, 5, 'automatique', 1, '2026-05-20 08:07:06', '2026-05-22 07:21:17'),
(9, 'Volkswagen', 'Multivan', '2021', 70.00, 'assets/vw_multivan_1.webp', 5, 'essence', 1, 7, 'automatique', 2, '2026-05-20 08:07:06', '2026-05-22 07:21:22');

-- --------------------------------------------------------

--
-- Structure de la table `vehicle_equipment`
--

DROP TABLE IF EXISTS `vehicle_equipment`;
CREATE TABLE IF NOT EXISTS `vehicle_equipment` (
  `vehicle_id` int NOT NULL,
  `equipment_id` int NOT NULL,
  PRIMARY KEY (`vehicle_id`,`equipment_id`),
  KEY `equipment_id` (`equipment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `vehicle_equipment`
--

INSERT INTO `vehicle_equipment` (`vehicle_id`, `equipment_id`) VALUES
(1, 1),
(2, 1),
(4, 1),
(6, 1),
(8, 1),
(9, 1),
(1, 2),
(3, 2),
(7, 2),
(9, 2),
(3, 3),
(5, 3),
(7, 3),
(9, 3),
(2, 4),
(5, 4),
(8, 4),
(4, 5),
(6, 5),
(8, 5);

-- --------------------------------------------------------

--
-- Structure de la table `vehicle_photo`
--

DROP TABLE IF EXISTS `vehicle_photo`;
CREATE TABLE IF NOT EXISTS `vehicle_photo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `vehicle_id` int NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `display_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `vehicle_id` (`vehicle_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `vehicle_photo`
--

INSERT INTO `vehicle_photo` (`id`, `vehicle_id`, `image_url`, `display_order`, `created_at`) VALUES
(1, 1, 'assets/toyota_corolla_2.webp', 1, '2026-05-20 08:07:06'),
(2, 1, 'assets/toyota_corolla_3.webp', 2, '2026-05-20 08:07:06'),
(3, 2, 'assets/honda_odyssey_2.webp', 1, '2026-05-20 08:07:06'),
(4, 2, 'assets/honda_odyssey_3.webp', 2, '2026-05-20 08:07:06'),
(5, 3, 'assets/jeep_wrangler_2.webp', 1, '2026-05-20 08:07:06'),
(6, 3, 'assets/jeep_wrangler_3.webp', 2, '2026-05-20 08:07:06'),
(7, 4, 'assets/mazda_cx5_2.webp', 1, '2026-05-20 08:07:06'),
(8, 4, 'assets/mazda_cx5_3.webp', 2, '2026-05-20 08:07:06'),
(9, 5, 'assets/ford_f150_2.webp', 1, '2026-05-20 08:07:06'),
(10, 5, 'assets/ford_f150_3.webp', 2, '2026-05-20 08:07:06'),
(11, 6, 'assets/bmw_4series_cab_2.webp', 1, '2026-05-20 08:07:06'),
(12, 6, 'assets/bmw_4series_cab_3.webp', 2, '2026-05-20 08:07:06'),
(13, 7, 'assets/hyundai_tucson_2.webp', 1, '2026-05-20 08:07:06'),
(14, 7, 'assets/hyundai_tucson_3.webp', 2, '2026-05-20 08:07:06'),
(15, 8, 'assets/mercedes_eclass_2.webp', 1, '2026-05-20 08:07:06'),
(16, 8, 'assets/mercedes_eclass_3.webp', 2, '2026-05-20 08:07:06'),
(17, 9, 'assets/vw_multivan_2.webp', 1, '2026-05-20 08:07:06'),
(18, 9, 'assets/vw_multivan_3.webp', 2, '2026-05-20 08:07:06');

-- --------------------------------------------------------

--
-- Structure de la table `vehicle_type`
--

DROP TABLE IF EXISTS `vehicle_type`;
CREATE TABLE IF NOT EXISTS `vehicle_type` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `vehicle_type`
--

INSERT INTO `vehicle_type` (`id`, `name`) VALUES
(6, 'Cabriolet'),
(4, 'Crossover'),
(2, 'Minivan'),
(5, 'Pickup'),
(1, 'Sedan'),
(3, 'SUV');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle` (`id`) ON DELETE RESTRICT;

--
-- Contraintes pour la table `vehicle`
--
ALTER TABLE `vehicle`
  ADD CONSTRAINT `vehicle_ibfk_1` FOREIGN KEY (`vehicle_type_id`) REFERENCES `vehicle_type` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `vehicle_equipment`
--
ALTER TABLE `vehicle_equipment`
  ADD CONSTRAINT `vehicle_equipment_ibfk_1` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vehicle_equipment_ibfk_2` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `vehicle_photo`
--
ALTER TABLE `vehicle_photo`
  ADD CONSTRAINT `vehicle_photo_ibfk_1` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
