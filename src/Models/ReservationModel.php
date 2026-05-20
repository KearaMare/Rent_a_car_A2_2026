<?php

namespace App\Models;

use PDO;

class ReservationModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Vérifie si le véhicule est déjà réservé sur la plage demandée.
     * Détecte tout chevauchement : nouvelle résa qui touche une existante.
     */
    public function isVehicleAvailable(int $vehicleId, string $startDate, string $endDate): bool
    {
        $sql = "
            SELECT COUNT(*) FROM reservation
            WHERE vehicle_id = :vehicle_id
              AND status IN ('pending', 'confirmed')
              AND start_date < :end_date
              AND end_date   > :start_date
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'vehicle_id' => $vehicleId,
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ]);

        return (int) $stmt->fetchColumn() === 0;
    }

    /**
     * Crée la réservation en base.
     */
    public function create(int $userId, int $vehicleId, string $startDate, string $endDate, float $totalPrice): int
    {
        $sql = "
            INSERT INTO reservation (user_id, vehicle_id, start_date, end_date, total_price, status)
            VALUES (:user_id, :vehicle_id, :start_date, :end_date, :total_price, 'pending')
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'user_id'     => $userId,
            'vehicle_id'  => $vehicleId,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'total_price' => $totalPrice,
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
