<?php
use PHPUnit\Framework\TestCase;

class VehicleModelTest extends TestCase
{
    private $pdo;
    private $model;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->exec("CREATE TABLE vehicle (id INTEGER PRIMARY KEY)");
        $this->model = new VehicleModel($this->pdo);
    }

    public function testCarExistsReturnsTrueWhenFound(): void
    {
        $this->pdo->exec("INSERT INTO vehicle (id) VALUES (42)");
        $this->assertTrue($this->model->carExists(42));
    }

    public function testCarExistsReturnsFalseWhenNotFound(): void
    {
        $this->assertFalse($this->model->carExists(1));
    }
}