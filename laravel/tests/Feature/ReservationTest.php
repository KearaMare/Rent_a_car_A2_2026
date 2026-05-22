<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sql_for_create_and_delete(): void
    {
        // 1. Load base data using the Seeder
        $this->seed(\Database\Seeders\VehiculeSeeder::class);

        // 2. Use a base ID
        $vehiculeId = 1;

        // 3. Create a reservation
        $reservationId = DB::table('reservation')->insertGetId([
            'email' => 'test@example.com',
            'vehicule_id' => $vehiculeId,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05',
            'total_price' => 200.00,
            'status' => 'pending',
            'created_at' => now(),
        ]);

        // Verify it exists
        $this->assertDatabaseHas('reservation', [
            'id' => $reservationId,
            'email' => 'test@example.com',
        ]);

        // 4. Delete the reservation
        DB::table('reservation')->where('id', $reservationId)->delete();

        // Verify it is gone
        $this->assertDatabaseMissing('reservation', [
            'id' => $reservationId,
        ]);
    }
}
