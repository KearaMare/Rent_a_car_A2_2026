-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 20 mai 2026 à 07:35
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
-- Base de données : `rentacar`
--

-- --------------------------------------------------------

--
-- Structure de la table `equipment`
--

DROP TABLE IF EXISTS `equipment`;
CREATE TABLE IF NOT EXISTS `equipment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `equipment`
--

INSERT INTO `equipment` (`id`, `name`) VALUES
(1, 'GPS'),
(2, 'Bluetooth'),
(3, 'Sièges chauffants'),
(4, 'Caméra de recul'),
(5, 'Toit ouvrant');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

DROP TABLE IF EXISTS `reservation`;
CREATE TABLE IF NOT EXISTS `reservation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vehicule_id` int NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('pending','confirmed','cancelled','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `total_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicule_id` (`vehicule_id`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id`, `email`, `vehicule_id`, `start_date`, `end_date`, `created_at`, `status`, `total_price`) VALUES
(1, 'alice@example.com', 1, '2025-04-20', '2025-04-23', '2026-05-11 15:55:11', 'pending', 120.00),
(2, 'bob@example.com', 1, '2025-05-10', '2025-05-13', '2026-05-11 15:55:11', 'pending', 120.00),
(3, 'charlie@example.com', 2, '2025-04-25', '2025-04-30', '2026-05-11 15:55:11', 'pending', 325.00),
(4, 'diane@example.com', 2, '2025-06-01', '2025-06-05', '2026-05-11 15:55:11', 'pending', 260.00),
(5, 'ethan@example.com', 3, '2025-05-03', '2025-05-06', '2026-05-11 15:55:11', 'pending', 240.00),
(6, 'fay@example.com', 3, '2025-06-10', '2025-06-12', '2026-05-11 15:55:11', 'pending', 160.00),
(7, 'george@example.com', 4, '2025-04-22', '2025-04-24', '2026-05-11 15:55:11', 'pending', 110.00),
(8, 'hannah@example.com', 4, '2025-05-12', '2025-05-14', '2026-05-11 15:55:11', 'pending', 110.00),
(9, 'ian@example.com', 5, '2025-04-28', '2025-05-02', '2026-05-11 15:55:11', 'pending', 300.00),
(10, 'julia@example.com', 5, '2025-06-03', '2025-06-07', '2026-05-11 15:55:11', 'pending', 300.00),
(11, 'karl@example.com', 6, '2025-05-15', '2025-05-17', '2026-05-11 15:55:11', 'pending', 190.00),
(12, 'lara@example.com', 6, '2025-06-01', '2025-06-04', '2026-05-11 15:55:11', 'pending', 285.00),
(13, 'matt@example.com', 7, '2025-04-18', '2025-04-21', '2026-05-11 15:55:11', 'pending', 150.00),
(14, 'nina@example.com', 7, '2025-05-22', '2025-05-25', '2026-05-11 15:55:11', 'pending', 150.00),
(15, 'oliver@example.com', 8, '2025-04-27', '2025-04-30', '2026-05-11 15:55:11', 'pending', 270.00),
(16, 'penny@example.com', 8, '2025-05-15', '2025-05-18', '2026-05-11 15:55:11', 'pending', 270.00),
(17, 'quentin@example.com', 9, '2025-04-15', '2025-04-18', '2026-05-11 15:55:11', 'pending', 210.00),
(18, 'rita@example.com', 9, '2025-05-20', '2025-05-23', '2026-05-11 15:55:11', 'pending', 210.00),
(19, 'faure.martin2705@gmail.com', 2, '2026-05-09', '2026-05-21', '2026-05-19 10:08:12', 'pending', 0.00),
(20, 'faure.martin2705@gmail.com', 5, '2026-05-14', '2026-05-30', '2026-05-19 11:33:15', 'pending', 0.00),
(21, 'mfaure@edenschool.fr', 2, '2026-05-23', '2026-05-28', '2026-05-20 09:27:23', 'pending', 325.00),
(22, 'test@g.c', 2, '2026-06-07', '2026-06-09', '2026-05-20 09:27:59', 'pending', 130.00),
(23, 'faure.martin2705@gmail.com', 5, '2026-06-14', '2026-06-22', '2026-05-20 09:32:59', 'pending', 600.00);

-- --------------------------------------------------------

--
-- Structure de la table `vehicule`
--

DROP TABLE IF EXISTS `vehicule`;
CREATE TABLE IF NOT EXISTS `vehicule` (
  `id` int NOT NULL AUTO_INCREMENT,
  `brand` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` int NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `doors` int DEFAULT NULL,
  `fuel_type` enum('essence','diesel','électrique','hybride') COLLATE utf8mb4_unicode_ci NOT NULL,
  `air_conditioning` tinyint(1) DEFAULT '0',
  `seats` int DEFAULT NULL,
  `transmission` enum('automatique','manuelle') COLLATE utf8mb4_unicode_ci NOT NULL,
  `vehicule_type_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicule_type_id` (`vehicule_type_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `vehicule`
--

INSERT INTO `vehicule` (`id`, `brand`, `model`, `year`, `price_per_day`, `doors`, `fuel_type`, `air_conditioning`, `seats`, `transmission`, `vehicule_type_id`) VALUES
(1, 'Toyota', 'Corolla', 2021, 40.00, 4, 'essence', 1, 5, 'automatique', 1),
(2, 'Honda', 'Odyssey', 2022, 65.00, 5, 'essence', 1, 7, 'automatique', 2),
(3, 'Jeep', 'Wrangler', 2023, 80.00, 3, 'diesel', 1, 5, 'manuelle', 3),
(4, 'Mazda', 'CX-5', 2022, 55.00, 5, 'essence', 1, 5, 'automatique', 4),
(5, 'Ford', 'F-150', 2021, 75.00, 4, 'diesel', 1, 5, 'automatique', 5),
(6, 'BMW', '4 Series Cabriolet', 2023, 95.00, 2, 'essence', 1, 4, 'automatique', 6),
(7, 'Hyundai', 'Tucson', 2022, 50.00, 5, 'hybride', 1, 5, 'automatique', 4),
(8, 'Mercedes', 'E-Class', 2023, 90.00, 4, 'diesel', 1, 5, 'automatique', 1),
(9, 'Volkswagen', 'Multivan', 2021, 70.00, 5, 'essence', 1, 7, 'automatique', 2);

-- --------------------------------------------------------

--
-- Structure de la table `vehicule_availability`
--

DROP TABLE IF EXISTS `vehicule_availability`;
CREATE TABLE IF NOT EXISTS `vehicule_availability` (
  `id` int NOT NULL AUTO_INCREMENT,
  `vehicule_id` int NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `vehicule_id` (`vehicule_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `vehicule_equipment`
--

DROP TABLE IF EXISTS `vehicule_equipment`;
CREATE TABLE IF NOT EXISTS `vehicule_equipment` (
  `vehicule_id` int NOT NULL,
  `equipment_id` int NOT NULL,
  PRIMARY KEY (`vehicule_id`,`equipment_id`),
  KEY `equipment_id` (`equipment_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `vehicule_equipment`
--

INSERT INTO `vehicule_equipment` (`vehicule_id`, `equipment_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 4),
(3, 2),
(3, 3),
(4, 1),
(4, 5),
(5, 3),
(5, 4),
(6, 1),
(6, 5),
(7, 2),
(7, 3),
(8, 1),
(8, 4),
(8, 5),
(9, 1),
(9, 2),
(9, 3);

-- --------------------------------------------------------

--
-- Structure de la table `vehicule_photo`
--

DROP TABLE IF EXISTS `vehicule_photo`;
CREATE TABLE IF NOT EXISTS `vehicule_photo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `vehicule_id` int NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_order` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `vehicule_id` (`vehicule_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `vehicule_photo`
--

INSERT INTO `vehicule_photo` (`id`, `vehicule_id`, `image_url`, `display_order`, `created_at`) VALUES
(1, 1, './images/Toyota-Corolla.png', 0, '2026-05-11 15:55:11'),
(2, 2, './images/Honda-Odyssey.png', 0, '2026-05-11 15:55:11'),
(3, 3, './images/Jeep-Wrangler.png', 0, '2026-05-11 15:55:11'),
(4, 4, './images/Mazda-CX-5.png', 0, '2026-05-11 15:55:11'),
(5, 5, './images/Ford-F-150.png', 0, '2026-05-11 15:55:11'),
(6, 6, './images/Bmw-4-Series-Cabriolet.png', 0, '2026-05-11 15:55:11'),
(7, 7, './images/Hyundai-Tucson.png', 0, '2026-05-11 15:55:11'),
(8, 8, './images/Mercedes-E-Class.png', 0, '2026-05-11 15:55:11'),
(9, 9, './images/Volksvagen-Multivan.png', 0, '2026-05-11 15:55:11');

-- --------------------------------------------------------

--
-- Structure de la table `vehicule_type`
--

DROP TABLE IF EXISTS `vehicule_type`;
CREATE TABLE IF NOT EXISTS `vehicule_type` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `vehicule_type`
--

INSERT INTO `vehicule_type` (`id`, `name`) VALUES
(1, 'sedan'),
(2, 'minivan'),
(3, 'suv'),
(4, 'crossover'),
(5, 'pickup'),
(6, 'cabriolet');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
