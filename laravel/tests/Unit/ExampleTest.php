<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\View\View;
use App\Http\Controllers\CarController;
use Illuminate\Support\Facades\DB;


class ExampleTest extends TestCase
{
    public function test_sql_return_view(): void
    {
        $mock = \Mockery::mock(\Illuminate\Database\Query\Builder::class);

        DB::shouldReceive('table')
            ->once()
            ->with('vehicule')
            ->andReturn($mock);

        $mock->shouldReceive('join')
            ->once()
            ->with('vehicule_photo', 'vehicule.id', '=', 'vehicule_photo.vehicule_id')
            ->andReturnSelf();

        $mock->shouldReceive('get')
            ->once()
            ->andReturn(collect([]));

        $response = (new CarController())->getAllCar();

        $this->assertInstanceOf(View::class, $response);
    }
}
