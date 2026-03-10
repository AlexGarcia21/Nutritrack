<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Nutriologo;
use App\Models\Paciente;
use Illuminate\Support\Facades\Hash;

// IMPORTANTE: El nombre de la clase DEBE ser UsuarioSeeder
class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Nutriólogo (Pedro)
        $pedro = User::create([
            'nombre' => 'Pedro Sánchez',
            'rol' => 'Nutriologo',
            'correo' => 'pedro.sanchez@nutripro.com',
            'contrasena' => Hash::make('p3Dr054nchez')
        ]);

        Nutriologo::create([
            'usuario_id' => $pedro->id,
            'cedulaProfesional' => '12345678',
            'especialidad' => 'Deportiva'
        ]);

        // 2. Administrador (Vanessa)
        User::create([
            'nombre' => 'Vanessa Saucedo',
            'rol' => 'Administrador',
            'correo' => 'vanessa@nutripro.com',
            'contrasena' => Hash::make('vane1234')
        ]);

        // 3. Paciente (Lucía)
        $lucia = User::create([
            'nombre' => 'Lucía Méndez',
            'rol' => 'Paciente',
            'correo' => 'lucia.m@correo.com',
            'contrasena' => Hash::make('lucia123')
        ]);

        Paciente::create([
            'usuario_id' => $lucia->id,
            'nutriologo_id' => $pedro->id,
            'edad' => 25,
            'pesoActual' => 65.00,
            'altura' => 1.65,
            'imc' => 23.88
        ]);
    }
}