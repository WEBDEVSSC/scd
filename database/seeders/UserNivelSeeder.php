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
        $now = now();

        $niveles = [
            ['nivel' => 'ADMIN', 'role' => 'admin'],
            ['nivel' => 'SECRETARIO', 'role' => 'secretario'],
            ['nivel' => 'SUBSECRETARIO', 'role' => 'subSecretario'],
            ['nivel' => 'SUBDIRECTOR', 'role' => 'subDirector'],
            ['nivel' => 'TITULAR', 'role' => 'titularUnidad'],
            ['nivel' => 'JEFE DE DEPARTAMENTO', 'role' => 'jefeDepartamento'],
            ['nivel' => 'OPERATIVO', 'role' => 'operativo'],
        ];

        $rows = array_map(fn (array $item) => [
            ...$item,
            'created_at' => $now,
            'updated_at' => $now,
        ], $niveles);

        UsersNivel::upsert(
            $rows,
            ['nivel'], // Ajusta si tu índice único es otro (p. ej. ['role'])
            ['role', 'updated_at']
        );
    }
}
