<?php
use PHPUnit\Framework\TestCase;
use App\Models\VehicleModel; // <--- On ajoute \Models ici

class VehicleModelTest extends TestCase
{
    public function testCarExists(): void
    {
        $pdo = new PDO('mysql:host=localhost;dbname=rentcar', 'root', '');
        $model = new VehicleModel($pdo);

        $this->assertTrue($model->carExists(1));

        $this->assertFalse($model->carExists(999999));
    }
}