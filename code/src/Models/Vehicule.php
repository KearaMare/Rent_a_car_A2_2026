<?php

namespace MVC\Models;

use \PDO;

class Vehicule
{
    // Méthode pour obtenir une connexion PDO
private static function getConnection(): PDO
    {
        return new PDO(
            'mysql:host=' . HOST . ';dbname=' . DATABASE,
            USER,
            PASSWORD,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    // Récupère tous les véhicules avec leurs types et photos
    public static function getAllVehicles(): array
    {
        try {
            $pdo = self::getConnection();
            $query = $pdo->prepare("
                SELECT v.*, vt.name as type_name, vp.image_url as photo_url
                FROM vehicule v
                LEFT JOIN vehicule_type vt ON v.vehicule_type_id = vt.id
                LEFT JOIN vehicule_photo vp ON v.id = vp.vehicule_id AND vp.display_order = 0
            ");
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    // Récupère un véhicule par son ID avec son type et sa photo
    public static function getVehiclesByType($typeId)
    {
        try {
            $pdo = self::getConnection();
            $query = $pdo->prepare("
                SELECT v.*, vt.name as type_name, vp.image_url as photo_url
                FROM vehicule v
                LEFT JOIN vehicule_type vt ON v.vehicule_type_id = vt.id
                LEFT JOIN vehicule_photo vp ON v.id = vp.vehicule_id AND vp.display_order = 0
                WHERE v.vehicule_type_id = :typeId
            ");
            $query->execute([':typeId' => $typeId]);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    // Récupère les véhicules par type d'énergie
    public static function getVehiclesByEnergy($energy)
    {
        try {
            $pdo = self::getConnection();
            $query = $pdo->prepare("
                SELECT v.*, vt.name as type_name, vp.image_url as photo_url
                FROM vehicule v
                LEFT JOIN vehicule_type vt ON v.vehicule_type_id = vt.id
                LEFT JOIN vehicule_photo vp ON v.id = vp.vehicule_id AND vp.display_order = 0
                WHERE v.fuel_type = :energy
            ");
            $query->execute([':energy' => $energy]);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    // Récupère les véhicules par type de transmission
    public static function getVehiclesByGear($gear)
    {
        try {
            $pdo = self::getConnection();
            $query = $pdo->prepare("
                SELECT v.*, vt.name as type_name, vp.image_url as photo_url
                FROM vehicule v
                LEFT JOIN vehicule_type vt ON v.vehicule_type_id = vt.id
                LEFT JOIN vehicule_photo vp ON v.id = vp.vehicule_id AND vp.display_order = 0
                WHERE v.transmission = :gear
            ");
            $query->execute([':gear' => $gear]);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    // Récupère un véhicule par son ID avec son type et sa photo
    public static function getVehicleById(int $id): array|false
    {
        try {
            $pdo = self::getConnection();
            $query = $pdo->prepare("
                SELECT v.*, vt.name as type_name, vp.image_url as photo_url
                FROM vehicule v
                LEFT JOIN vehicule_type vt ON v.vehicule_type_id = vt.id
                LEFT JOIN vehicule_photo vp ON v.id = vp.vehicule_id AND vp.display_order = 0
                WHERE v.id = :id
            ");
            $query->execute([':id' => $id]);
            return $query->fetch(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

<<<<<<< HEAD
    public static function getVehiculeById(int $id): ?array
    {
        $record = self::getVehicleById($id);
        return $record === false ? null : $record;
    }

    public static function getReservedDates(int $vehiculeId): array
    {
        try {
            $pdo = self::getConnection();
            $query = $pdo->prepare(
                "SELECT start_date, end_date FROM reservation WHERE vehicule_id = :vehicule_id AND end_date >= CURDATE()"
            );
            $query->execute([':vehicule_id' => $vehiculeId]);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    public static function isAvailable(int $vehiculeId, string $startDate, string $endDate): bool
    {
        try {
            $pdo = self::getConnection();
            $query = $pdo->prepare(
                "SELECT COUNT(*) FROM reservation WHERE vehicule_id = :vehicule_id AND start_date <= :end_date AND end_date >= :start_date"
            );
            $query->execute([
                ':vehicule_id' => $vehiculeId,
                ':start_date' => $startDate,
                ':end_date' => $endDate,
            ]);

            return (int) $query->fetchColumn() === 0;
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    public static function setReservation(
        int $vehiculeId,
        string $startDate,
        string $endDate,
        string $email
    ) {
        if (!self::isAvailable($vehiculeId, $startDate, $endDate)) {
            return false;
        }

        $vehicule = self::getVehicleById($vehiculeId);
        if (!$vehicule) {
            return false;
        }

        $start = new \DateTime($startDate);
        $end = new \DateTime($endDate);
        $days = (int) $start->diff($end)->format('%a');
        if ($days <= 0) {
            return false;
        }

        $totalPrice = $days * (float) $vehicule['price_per_day'];

        $pdo = self::getConnection();
        $sql = "INSERT INTO reservation
            (email, vehicule_id, start_date, end_date, status, total_price)
            VALUES
            (:email, :vehicule_id, :start_date, :end_date, :status, :total_price)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':email' => $email,
            ':vehicule_id' => $vehiculeId,
            ':start_date' => $startDate,
            ':end_date' => $endDate,
            ':status' => 'pending',
            ':total_price' => $totalPrice,
        ]);
    }

=======
    // Récupère les véhicules filtrés par type, énergie, transmission et triés
>>>>>>> 935fb6e8e71d66c346b8b9745f46e31d45ebf55b
    public static function getFilteredVehicles($typeId = null, $energy = null, $gear = null, $sort = null)
    {
        try {
            $pdo = self::getConnection();
            $sql = "
                SELECT v.*, vt.name as type_name, vp.image_url as photo_url
                FROM vehicule v
                LEFT JOIN vehicule_type vt ON v.vehicule_type_id = vt.id
                LEFT JOIN vehicule_photo vp ON v.id = vp.vehicule_id AND vp.display_order = 0
                WHERE 1=1
            ";

            $params = [];

            if ($typeId) {
                $sql .= " AND v.vehicule_type_id = :typeId";
                $params[':typeId'] = $typeId;
            }

            if ($energy) {
                $sql .= " AND v.fuel_type = :energy";
                $params[':energy'] = $energy;
            }

            if ($gear) {
                $sql .= " AND v.transmission = :gear";
                $params[':gear'] = $gear;
            }

            if ($sort) {
                switch ($sort) {
                    case 'price_asc':
                        $sql .= " ORDER BY v.price_per_day ASC";
                        break;
                    case 'price_desc':
                        $sql .= " ORDER BY v.price_per_day DESC";
                        break;
                    case 'name_asc':
                        $sql .= " ORDER BY v.brand ASC";
                        break;
                    case 'name_desc':
                        $sql .= " ORDER BY v.brand DESC";
                        break;
                    default:
                        $sql .= " ORDER BY v.id ASC";
                }
            } else {
                $sql .= " ORDER BY v.id ASC";
            }

            $query = $pdo->prepare($sql);
            $query->execute($params);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    // Récupère tous les types de véhicules
    public static function getVehicleTypes()
    {
        try {
            $pdo = self::getConnection();
            $query = $pdo->prepare("SELECT id, name FROM vehicule_type");
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    // Récupère tous les types d'énergie
    public static function getEnergyTypes()
    {
        return ['essence', 'diesel', 'électrique', 'hybride'];
    }

    // Récupère tous les types de transmission
    public static function getGearTypes()
    {
        return ['automatique', 'manuelle'];
    }
<<<<<<< HEAD
=======

    // Enregistre une réservation dans la base de données
    public static function setReservation(
        int $vehiculeId,
        string $startDate,
        string $endDate,
        string $email
    ) {
        $pdo = self::getConnection();

        $sql = "INSERT INTO reservation
            (email, vehicule_id, start_date, end_date, status, total_price)
            VALUES
            (:email, :vehicule_id, :start_date, :end_date, :status, :total_price)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':email' => $email,
            ':vehicule_id' => $vehiculeId,
            ':start_date' => $startDate,
            ':end_date' => $endDate,
            ':status' => 'pending',
            ':total_price' => 0
        ]);
    }

    // Envoie un email de confirmation de réservation
    public static function sendReservationMail($email, $startDate, $endDate)
    {
        $subject = "Reservation confirmée";

        $message = "
        Votre réservation est confirmée ✅

        Début : $startDate
        Fin : $endDate

        Merci pour votre confiance !
    ";

        $headers = "From: no-reply@tonsite.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        mail($email, $subject, $message, $headers);
    }
>>>>>>> 935fb6e8e71d66c346b8b9745f46e31d45ebf55b
}
