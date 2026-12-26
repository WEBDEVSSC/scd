<?php

namespace Database\Seeders;

use App\Models\UsersNivel;
use Illuminate\Database\Seeder;

class UserNivelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $niveles = [
            ['nivel' => 'ADMIN', 'role' => 'admin'],
            ['nivel' => 'SECRETARIO', 'role' => 'secretario'],
            ['nivel' => 'SUBSECRETARIO', 'role' => 'subSecretario'],
            ['nivel' => 'SUBDIRECTOR', 'role' => 'subDirector'],
            ['nivel' => 'TITULAR', 'role' => 'titularUnidad'],
            ['nivel' => 'JEFE DE DEPARTAMENTO', 'role' => 'jefeDepartamento'],
            ['nivel' => 'OPERATIVO', 'role' => 'operativo'],
        ];

        foreach ($niveles as $nivel) {
            UsersNivel::updateOrCreate(
                ['nivel' => $nivel['nivel']],
                ['role' => $nivel['role']]
            );
        }

        $this->command?->info('UserNivelSeeder: ' . count($niveles) . ' niveles insertados o actualizados correctamente.');
    }
}
