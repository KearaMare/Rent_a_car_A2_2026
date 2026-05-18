-- =============================================
-- BASE DE DONNÉES CAR RENTAL (Version Corrigée)
-- =============================================

CREATE DATABASE IF NOT EXISTS `rentcar` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `rentcar`;

-- =============================================
-- 1. TYPES DE VÉHICULES
-- =============================================
CREATE TABLE vehicle_type (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 2. VÉHICULES
-- =============================================
CREATE TABLE vehicle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(80) NOT NULL,
    model VARCHAR(80) NOT NULL,
    year YEAR NOT NULL,
    price_per_day DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    doors TINYINT NOT NULL,
    fuel_type ENUM('essence', 'diesel', 'électrique', 'hybride') NOT NULL,
    air_conditioning BOOLEAN NOT NULL DEFAULT FALSE,
    seats TINYINT NOT NULL,
    transmission ENUM('manuelle', 'automatique') NOT NULL,
    vehicle_type_id INT NOT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (vehicle_type_id) REFERENCES vehicle_type(id) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 3. PHOTOS DES VÉHICULES
-- =============================================
CREATE TABLE IF NOT EXISTS `vehicle_photo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `vehicle_id` int NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `display_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `vehicle_id` (`vehicle_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =============================================
-- 4. UTILISATEURS
-- =============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    is_admin BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 5. RÉSERVATIONS
-- =============================================
CREATE TABLE reservation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES vehicle(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 6. ÉQUIPEMENTS (tu les avais, on les garde)
-- =============================================
CREATE TABLE equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE vehicle_equipment (
    vehicle_id INT NOT NULL,
    equipment_id INT NOT NULL,
    PRIMARY KEY (vehicle_id, equipment_id),
    FOREIGN KEY (vehicle_id) REFERENCES vehicle(id) ON DELETE CASCADE,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- DONNÉES DE TEST
-- =============================================

-- Types de véhicules
INSERT INTO vehicle_type (name) VALUES 
('Sedan'), ('Minivan'), ('SUV'), ('Crossover'), ('Pickup'), ('Cabriolet');

-- Équipements
INSERT INTO equipment (name) VALUES 
('GPS'), ('Bluetooth'), ('Sièges chauffants'), 
('Caméra de recul'), ('Toit ouvrant');

-- Utilisateurs (pour les réservations)
INSERT INTO users (name, email, password, is_admin) VALUES
('Alice Dupont', 'alice@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0), -- password = password
('Bob Martin', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0);

-- Véhicules (corrigé)
INSERT INTO vehicle (brand, model, year, price_per_day, doors, fuel_type, air_conditioning, seats, transmission, vehicle_type_id, image_url) VALUES
('Toyota', 'Corolla', 2021, 40.00, 4, 'essence', TRUE, 5, 'automatique', 1, 'assets/toyota_corolla_1.jpg'),
('Honda', 'Odyssey', 2022, 65.00, 5, 'essence', TRUE, 7, 'automatique', 2, 'assets/honda_odyssey_1.jpg'),
('Jeep', 'Wrangler', 2023, 80.00, 3, 'diesel', TRUE, 5, 'manuelle', 3, 'assets/jeep_wrangler_1.jpg'),
('Mazda', 'CX-5', 2022, 55.00, 5, 'essence', TRUE, 5, 'automatique', 4, 'assets/mazda_cx5_1.jpg'),
('Ford', 'F-150', 2021, 75.00, 4, 'diesel', TRUE, 5, 'automatique', 5, 'assets/ford_f150_1.jpg'),
('BMW', '4 Series Cabriolet', 2023, 95.00, 2, 'essence', TRUE, 4, 'automatique', 6, 'assets/bmw_4series_cab_1.jpg'),
('Hyundai', 'Tucson', 2022, 50.00, 5, 'hybride', TRUE, 5, 'automatique', 4, 'assets/hyundai_tucson_1.jpg'),
('Mercedes', 'E-Class', 2023, 90.00, 4, 'diesel', TRUE, 5, 'automatique', 1, 'assets/mercedes_eclass_1.jpg'),
('Volkswagen', 'Multivan', 2021, 70.00, 5, 'essence', TRUE, 7, 'automatique', 2, 'assets/vw_multivan_1.jpg');

-- Photos
INSERT INTO `vehicle_photo` (`id`, `vehicle_id`, `image_url`, `display_order`, `created_at`) VALUES
(1, 1, 'assets/toyota_corolla_1.svg', 0, '2026-05-12 07:25:37'),
(2, 2, 'assets/honda_odyssey_1.svg', 0, '2026-05-12 07:25:37'),
(3, 3, 'assets/jeep_wrangler_1.svg', 0, '2026-05-12 07:25:37'),
(4, 4, 'assets/mazda_cx5_1.svg', 0, '2026-05-12 07:25:37'),
(5, 5, 'assets/ford_f150_1.svg', 0, '2026-05-12 07:25:37'),
(6, 6, 'assets/bmw_4series_cab_1.svg', 0, '2026-05-12 07:25:37'),
(7, 7, 'assets/hyundai_tucson_1.svg', 0, '2026-05-12 07:25:37'),
(8, 8, 'assets/imgmercedes_eclass_1.svg', 0, '2026-05-12 07:25:37'),
(9, 9, 'assets/vw_multivan_1.svg', 0, '2026-05-12 07:25:37');


-- Associations équipements
INSERT INTO vehicle_equipment (vehicle_id, equipment_id) VALUES
(1,1),(1,2),(2,1),(2,4),(3,2),(3,3),(4,1),(4,5),
(5,3),(5,4),(6,1),(6,5),(7,2),(7,3),(8,1),(8,4),(8,5),(9,1),(9,2),(9,3);

-- Réservations (adaptées avec user_id)
INSERT INTO reservation (user_id, vehicle_id, start_date, end_date, total_price, status) VALUES
(1, 1, '2025-04-20', '2025-04-23', 120.00, 'confirmed'),
(2, 1, '2025-05-10', '2025-05-13', 120.00, 'pending'),
(1, 2, '2025-04-25', '2025-04-30', 325.00, 'confirmed');