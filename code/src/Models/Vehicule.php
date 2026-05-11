<?php

namespace MVC\Models;

use \PDO;

class Vehicule
{
    public static function getAllVehicles()
    {
        try {
            $pdo = new PDO(
                'mysql:host=' . HOST . ';dbname=' . DATABASE,
                USER,
                PASSWORD,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            
            $query = $pdo->prepare("SELECT * FROM vehicule");
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die('Erreur de connexion : ' . $e->getMessage());
        }
    }
}

