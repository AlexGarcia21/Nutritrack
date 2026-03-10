<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nutriologo;
use App\Models\Dieta;

class DietaSeeder extends Seeder
{
    public function run(): void
    {
        $nutriologo = Nutriologo::first();

        if ($nutriologo) {
            Dieta::create([
                'nutriologo_id' => $nutriologo->usuario_id,
                'fechaInicio' => '2026-03-01',
                'fechaFin' => '2026-03-31',
                'descripcion' => 'Plan de Definición Muscular - Alto en Proteína'
            ]);

            Dieta::create([
                'nutriologo_id' => $nutriologo->usuario_id,
                'fechaInicio' => '2026-03-01',
                'fechaFin' => '2026-04-01',
                'descripcion' => 'Dieta Keto para Control de Peso'
            ]);

            Dieta::create([
                'nutriologo_id' => $nutriologo->usuario_id,
                'fechaInicio' => '2026-03-05',
                'fechaFin' => '2026-05-05',
                'descripcion' => 'Régimen Vegetariano Balanceado'
            ]);
        }
    }
}