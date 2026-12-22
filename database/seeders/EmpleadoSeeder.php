<?php

namespace Database\Seeders;

use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Nivel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Cargo::query()->count() === 0) {
            $this->call(CargoSeeder::class);
        }

        if (Nivel::query()->count() === 0) {
            $this->call(NivelSeeder::class);
        }

        $cargoIds = Cargo::query()->pluck('idcargo')->all();
        $nivelIds = Nivel::query()->pluck('idnivel')->all();

        $faker = fake('es_MX');
        $usedEmails = Empleado::withTrashed()->pluck('email')->flip()->all();

        for ($i = 1; $i <= 50; $i++) {
            $nombre = $this->sanitizeName($faker->firstName());
            $primerApellido = $this->sanitizeName($faker->lastName());
            $segundoApellido = $this->sanitizeName($faker->lastName());

            $email = $this->generateUniqueEmail($nombre, $primerApellido, $usedEmails);
            $usedEmails[$email] = true;

            Empleado::create([
                'nombre' => $nombre,
                'primer_apellido' => $primerApellido,
                'segundo_apellido' => $segundoApellido,
                'email' => $email,
                'idcargo' => $faker->randomElement($cargoIds),
                'idnivel' => $faker->randomElement($nivelIds),
                'fecha_contraracion' => $faker->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
                'foto' => null,
            ]);
        }
    }

    /**
     * Keep only letters and single spaces so seeded names satisfy form validation.
     */
    private function sanitizeName(string $value): string
    {
        $clean = preg_replace('/[^\p{L}\s]/u', '', $value) ?? '';
        $normalized = trim((string) preg_replace('/\s+/', ' ', $clean));

        return $normalized !== '' ? $normalized : 'Empleado';
    }

    /**
     * Build a unique, domain-valid email address.
     *
     * @param  array<string, int|bool>  $usedEmails
     */
    private function generateUniqueEmail(string $nombre, string $primerApellido, array $usedEmails): string
    {
        $base = Str::slug($nombre.'.'.$primerApellido, '.');
        $base = $base !== '' ? $base : 'empleado';

        $counter = 1;
        do {
            $suffix = $counter === 1 ? '' : (string) $counter;
            $candidate = "{$base}{$suffix}@leko.com";
            $counter++;
        } while (isset($usedEmails[$candidate]));

        return $candidate;
    }
}
