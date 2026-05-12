<?php
use PHPUnit\Framework\TestCase;
use App\Models\VehicleModel;

class VehicleModelTest extends TestCase
{
    // Vérifie si un véhicule existe
    public function testCarExists(): void
    {
        $pdo = new PDO('mysql:host=localhost;dbname=rentcar', 'root', '');
        $model = new VehicleModel($pdo);

        $this->assertTrue($model->carExists(1));

        $this->assertFalse($model->carExists(999999));
    }

    // On regarde si tous les types d'essences sont présents
    public function testGetFuelsReturnsAllExpectedTypes(): void
    {
        $pdo = new PDO('mysql:host=localhost;dbname=rentcar', 'root', '');
        $model = new VehicleModel($pdo);

        $fuels = $model->getFuels();
        $fuelNames = array_column($fuels, 'fuel_type');

        $this->assertContains('essence', $fuelNames);
        $this->assertContains('diesel', $fuelNames);
        $this->assertContains('hybride', $fuelNames);
    }

    // On demande uniquement les voitures essences
    public function testGetCarBySearchFiltersByFuel(): void
    {
        $pdo = new PDO('mysql:host=localhost;dbname=rentcar', 'root', '');
        $model = new VehicleModel($pdo);

        $results = $model->getCarBySearch(null, 'essence', null);

        foreach ($results as $car) {
            $this->assertEquals('essence', $car['fuel_type'], "Petit soucis..");
        }
    }
}