<?php

require __DIR__ . '/../../src/config/config.php';
require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/../../src/helper.php';

use MVC\Models\Vehicule;

header('Content-Type: application/json; charset=utf-8');

try {
    $vehiculeId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($vehiculeId <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Identifiant de véhicule invalide.']);
        exit;
    }

    $reservedRanges = Vehicule::getReservedDates($vehiculeId);
    $disabledDates = [];

    foreach ($reservedRanges as $range) {
        $start = new DateTime($range['start_date']);
        $end = new DateTime($range['end_date']);
        $end->modify('+1 day');

        $interval = new DateInterval('P1D');
        $period = new DatePeriod($start, $interval, $end);

        foreach ($period as $date) {
            $disabledDates[] = $date->format('Y-m-d');
        }
    }

    // Retirer les doublons si nécessaire
    $disabledDates = array_values(array_unique($disabledDates));

    echo json_encode($disabledDates);
    exit;
} catch (\Throwable $exception) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur : ' . $exception->getMessage()]);
    exit;
}
