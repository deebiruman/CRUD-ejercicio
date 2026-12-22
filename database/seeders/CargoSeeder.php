<?php

namespace Database\Seeders;

use App\Models\Cargo;
use Illuminate\Database\Seeder;

class CargoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cargos = [
            'Director General',
            'Gerente de Operaciones',
            'Gerente de Recursos Humanos',
            'Gerente de Finanzas',
            'Líder Técnico',
            'Arquitecto de Software',
            'Desarrollador Backend',
            'Desarrollador Frontend',
            'Desarrollador Full Stack',
            'Ingeniero de Datos',
            'Analista de Calidad',
            'Diseñador UX UI',
            'Administrador de Sistemas',
            'Soporte Técnico',
            'Contador General',
        ];

        foreach ($cargos as $nombreCargo) {
            $exists = Cargo::query()
                ->whereRaw('LOWER(nombre_cargo) = LOWER(?)', [$nombreCargo])
                ->exists();

            if (! $exists) {
                Cargo::create(['nombre_cargo' => $nombreCargo]);
            }
        }
    }
}
