-- =============================================
-- BASE DE DONNÉES CAR RENTAL 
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
CREATE TABLE vehicle_photo (
    id INT NOT NULL AUTO_INCREMENT,
    vehicle_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    display_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY vehicle_id (vehicle_id),
    FOREIGN KEY (vehicle_id) REFERENCES vehicle(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
-- 6. ÉQUIPEMENTS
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
-- DONNÉES
-- =============================================

INSERT INTO vehicle_type (name) VALUES
('Sedan'), ('Minivan'), ('SUV'), ('Crossover'), ('Pickup'), ('Cabriolet');

INSERT INTO equipment (name) VALUES
('GPS'), ('Bluetooth'), ('Sièges chauffants'),
('Caméra de recul'), ('Toit ouvrant');

INSERT INTO users (name, email, password, is_admin) VALUES
('Alice Dupont', 'alice@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Bob Martin',   'bob@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0);

-- vehicle.image_url = image _1 (principale)
INSERT INTO vehicle (brand, model, year, price_per_day, doors, fuel_type, air_conditioning, seats, transmission, vehicle_type_id, image_url) VALUES
('Toyota',     'Corolla',           2021, 40.00, 4, 'essence',    TRUE, 5, 'automatique', 1, 'assets/toyota_corolla_1.webp'),
('Honda',      'Odyssey',           2022, 65.00, 5, 'essence',    TRUE, 7, 'automatique', 2, 'assets/honda_odyssey_1.webp'),
('Jeep',       'Wrangler',          2023, 80.00, 3, 'diesel',     TRUE, 5, 'manuelle',    3, 'assets/jeep_wrangler_1.webp'),
('Mazda',      'CX-5',              2022, 55.00, 5, 'essence',    TRUE, 5, 'automatique', 4, 'assets/mazda_cx5_1.webp'),
('Ford',       'F-150',             2021, 75.00, 4, 'diesel',     TRUE, 5, 'automatique', 5, 'assets/ford_f150_1.webp'),
('BMW',        '4 Series Cabriolet',2023, 95.00, 2, 'essence',    TRUE, 4, 'automatique', 6, 'assets/bmw_4series_cab_1.webp'),
('Hyundai',    'Tucson',            2022, 50.00, 5, 'hybride',    TRUE, 5, 'automatique', 4, 'assets/hyundai_tucson_1.webp'),
('Mercedes',   'E-Class',           2023, 90.00, 4, 'diesel',     TRUE, 5, 'automatique', 1, 'assets/mercedes_eclass_1.webp'),
('Volkswagen', 'Multivan',          2021, 70.00, 5, 'essence',    TRUE, 7, 'automatique', 2, 'assets/vw_multivan_1.webp');

-- vehicle_photo : _2 et _3 par véhicule (miniatures)
INSERT INTO vehicle_photo (vehicle_id, image_url, display_order) VALUES
(1, 'assets/toyota_corolla_2.webp',   1),
(1, 'assets/toyota_corolla_3.webp',   2),
(2, 'assets/honda_odyssey_2.webp',    1),
(2, 'assets/honda_odyssey_3.webp',    2),
(3, 'assets/jeep_wrangler_2.webp',    1),
(3, 'assets/jeep_wrangler_3.webp',    2),
(4, 'assets/mazda_cx5_2.webp',        1),
(4, 'assets/mazda_cx5_3.webp',        2),
(5, 'assets/ford_f150_2.webp',        1),
(5, 'assets/ford_f150_3.webp',        2),
(6, 'assets/bmw_4series_cab_2.webp',  1),
(6, 'assets/bmw_4series_cab_3.webp',  2),
(7, 'assets/hyundai_tucson_2.webp',   1),
(7, 'assets/hyundai_tucson_3.webp',   2),
(8, 'assets/mercedes_eclass_2.webp',  1),
(8, 'assets/mercedes_eclass_3.webp',  2),
(9, 'assets/vw_multivan_2.webp',      1),
(9, 'assets/vw_multivan_3.webp',      2);

INSERT INTO vehicle_equipment (vehicle_id, equipment_id) VALUES
(1,1),(1,2),
(2,1),(2,4),
(3,2),(3,3),
(4,1),(4,5),
(5,3),(5,4),
(6,1),(6,5),
(7,2),(7,3),
(8,1),(8,4),(8,5),
(9,1),(9,2),(9,3);

INSERT INTO reservation (user_id, vehicle_id, start_date, end_date, total_price, status) VALUES
(1, 1, '2026-06-01', '2026-06-04', 120.00, 'confirmed'),
(2, 1, '2026-06-10', '2026-06-13', 120.00, 'pending'),
(1, 2, '2026-06-05', '2026-06-10', 325.00, 'confirmed');