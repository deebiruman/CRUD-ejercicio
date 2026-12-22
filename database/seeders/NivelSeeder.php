<?php

namespace Database\Seeders;

use App\Models\Nivel;
use Illuminate\Database\Seeder;

class NivelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salarios = [
            8500.00,
            10500.00,
            12500.00,
            15000.00,
            18000.00,
            21000.00,
            24500.00,
            28000.00,
            32000.00,
            36000.00,
            40000.00,
            45000.00,
            52000.00,
            60000.00,
            72000.00,
        ];

        foreach ($salarios as $salario) {
            Nivel::firstOrCreate(['salario' => $salario]);
        }
    }
}
