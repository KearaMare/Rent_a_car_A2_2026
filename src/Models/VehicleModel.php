<?php

namespace App\Models;

use PDO;

class VehicleModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /* 1. Récupère TOUTES les voitures pour l'affichage */
    public function getAllCars(): array
    {
        $sql = "
            SELECT 
                v.id,
                v.brand,
                v.model,
                v.price_per_day,
                vp.image_url,
                v.fuel_type,
                v.transmission,
                v.air_conditioning,
                v.vehicle_type_id,
                vt.name AS vehicle_type_name
            FROM vehicle v
            JOIN vehicle_type vt ON v.vehicle_type_id = vt.id 
            JOIN vehicle_photo vp ON v.id = vp.vehicle_id
            ORDER BY v.brand ASC, v.model ASC
        ";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* 2. Recherche/filtrage des voitures */
    public function getCarBySearch(?int $vehicle_type_id = null, ?string $fuel_type = null, ?string $transmission = null): array
    {
        $sql = "
            SELECT 
                v.id,
                v.brand,
                v.model,
                v.price_per_day,
                COALESCE(
                    (
                        SELECT image_url
                        FROM vehicle_photo vp
                        WHERE vp.vehicle_id = v.id
                        ORDER BY vp.display_order ASC, vp.id ASC
                        LIMIT 1
                    ),
                    v.image_url
                ) AS image_url,
                v.fuel_type,
                v.transmission,
                v.air_conditioning,
                v.vehicle_type_id,
                vt.name AS vehicle_type_name
            FROM vehicle v
            JOIN vehicle_type vt ON v.vehicle_type_id = vt.id
            WHERE 1=1
        ";

        $params = [];

        if ($vehicle_type_id !== null) {
            $sql .= " AND v.vehicle_type_id = :vehicle_type_id";
            $params['vehicle_type_id'] = $vehicle_type_id;
        }

        if ($fuel_type !== null && $fuel_type !== '') {
            $sql .= " AND v.fuel_type = :fuel_type";
            $params['fuel_type'] = $fuel_type;
        }

        if ($transmission !== null && $transmission !== '') {
            $sql .= " AND v.transmission = :transmission";
            $params['transmission'] = $transmission;
        }

        $sql .= " ORDER BY v.brand ASC, v.model ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* 3. Récupère TOUTES les informations d'une voiture + ses photos */
    public function getFullCar(int $id): ?array
    {
        // Informations principales du véhicule
        $sql = "
            SELECT 
                v.*,
                vt.name AS vehicle_type_name
            FROM vehicle v
            JOIN vehicle_type vt ON v.vehicle_type_id = vt.id
            WHERE v.id = :id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $car = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$car) {
            return null;
        }

        // Photos supplémentaires
        $sqlPhotos = "
            SELECT image_url, display_order
            FROM vehicle_photo
            WHERE vehicle_id = :vehicle_id
            ORDER BY display_order ASC, id ASC
        ";

        $stmt = $this->pdo->prepare($sqlPhotos);
        $stmt->execute(['vehicle_id' => $id]);
        $car['photos'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($car['photos'])) {
            $car['image_url'] = $car['photos'][0]['image_url'];
        }

        // Optionnel : équipements
        $sqlEquip = "
            SELECT e.name
            FROM equipment e
            JOIN vehicle_equipment ve ON e.id = ve.equipment_id
            WHERE ve.vehicle_id = :vehicle_id
            ORDER BY e.name
        ";

        $stmt = $this->pdo->prepare($sqlEquip);
        $stmt->execute(['vehicle_id' => $id]);
        $car['equipments'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

        return $car;
    }

    /* Liste des types de véhicules (pour les filtres) */
    public function getVehicleTypes(): array
    {
        $stmt = $this->pdo->query("SELECT id AS vehicle_type_id, name AS vehicle_type_name FROM vehicle_type ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGears(): array
    {
        $stmt = $this->pdo->query("SELECT DISTINCT transmission FROM vehicle ORDER BY transmission");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFuels(): array
    {
        $stmt = $this->pdo->query("SELECT DISTINCT fuel_type FROM vehicle ORDER BY fuel_type");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Vérifie si un véhicule existe
    public function carExists(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM vehicle WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetchColumn() > 0;
    }
}