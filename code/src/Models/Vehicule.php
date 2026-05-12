<?php

namespace MVC\Models;

use \PDO;

class Vehicule
{
    private static function getConnection(): PDO
    {
        return new PDO(
            'mysql:host=' . HOST . ';dbname=' . DATABASE,
            USER,
            PASSWORD,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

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

    public static function getVehicleBySlug(string $slug): ?array
    {
        try {
            $pdo = self::getConnection();
            $query = $pdo->prepare("
                SELECT v.*, vt.name as type_name, vp.image_url as photo_url
                FROM vehicule v
                LEFT JOIN vehicule_type vt ON v.vehicule_type_id = vt.id
                LEFT JOIN vehicule_photo vp ON v.id = vp.vehicule_id AND vp.display_order = 0
                WHERE v.id = :slug
            ");
            $query->execute([':slug' => $slug]);
            return $query->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (\PDOException $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }
}