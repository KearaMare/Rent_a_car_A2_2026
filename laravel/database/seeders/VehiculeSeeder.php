<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehiculeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('vehicule_type')->insert([
            ['name' => 'Berline'],
            ['name' => 'SUV'],
            ['name' => 'Citadine'],
        ]);

        DB::table('vehicule')->insert([
            [
                'id' => 1,
                'brand' => 'Toyota',
                'model' => 'Yaris',
                'year' => 2022,
                'price_per_day' => 50.00,
                'fuel_type' => 'essence',
                'transmission' => 'manuelle',
                'vehicule_type_id' => 1,
            ],
            [
                'id' => 2,
                'brand' => 'Tesla',
                'model' => 'Model 3',
                'year' => 2023,
                'price_per_day' => 120.00,
                'fuel_type' => 'électrique',
                'transmission' => 'automatique',
                'vehicule_type_id' => 1,
            ],
        ]);
    }
}
