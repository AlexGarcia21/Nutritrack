<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Llamamos a los seeders manuales (Asegúrate de que estos archivos existan)
        $this->call([
            UsuarioSeeder::class,
            DietaSeeder::class,
        ]);

        // 2. Creamos 5 Administradores aleatorios usando Factories
        User::factory(5)->create([
            'rol' => 'Administrador',
        ]);

        // 3. Creamos 50 Pacientes aleatorios usando Factories
        User::factory(50)->create([
            'rol' => 'Paciente',
        ]);
    }
}