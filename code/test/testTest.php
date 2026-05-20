<?php

declare(strict_types=1);

namespace MVC;

use PHPUnit\Framework\TestCase;
use MVC\Models\Vehicule;
use MVC\Models\ChambreManager;

use function PHPUnit\Framework\assertEmpty;

include 'src/config/config.php';

final class testTest extends TestCase
{
    protected $tm;

    /**
     * @before
     */
    public function initTestEnvironment()
    {
        // cette méthode est exécutée avant chaque test
        $this->tm = new Vehicule();
    }

    public function testVehicle(): void
    {
        $result = $this->tm->find1('Toyota', 1);

        $this->assertIsArray($result);

        $this->assertEquals(1, $result['id']);
        $this->assertEquals('Toyota', $result['brand']);
    }

        public function testVehicle2(): void
    {
        $result = $this->tm->find1('Volkswagen', 9);

        $this->assertIsArray($result);

        $this->assertEquals(9, $result['id']);
        $this->assertEquals('Volkswagen', $result['brand']);
    }
}
