<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Habitacion;

class HabitacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $habitaciones = [
            [
                'numero' => '101',
                'tipo' => 'Individual',
                'precio_noche' => 150000,
                'estado' => 'libre'
            ],
            [
                'numero' => '102',
                'tipo' => 'Individual',
                'precio_noche' => 150000,
                'estado' => 'libre'
            ],
            [
                'numero' => '103',
                'tipo' => 'Doble',
                'precio_noche' => 200000,
                'estado' => 'ocupada'
            ],
            [
                'numero' => '104',
                'tipo' => 'Doble',
                'precio_noche' => 200000,
                'estado' => 'libre'
            ],
            [
                'numero' => '201',
                'tipo' => 'Suite',
                'precio_noche' => 350000,
                'estado' => 'libre'
            ],
            [
                'numero' => '202',
                'tipo' => 'Suite',
                'precio_noche' => 350000,
                'estado' => 'mantenimiento'
            ],
            [
                'numero' => '203',
                'tipo' => 'Familiar',
                'precio_noche' => 450000,
                'estado' => 'libre'
            ],
            [
                'numero' => '204',
                'tipo' => 'Familiar',
                'precio_noche' => 450000,
                'estado' => 'ocupada'
            ],
            [
                'numero' => '301',
                'tipo' => 'Individual',
                'precio_noche' => 160000,
                'estado' => 'libre'
            ],
            [
                'numero' => '302',
                'tipo' => 'Doble',
                'precio_noche' => 220000,
                'estado' => 'libre'
            ],
            [
                'numero' => '303',
                'tipo' => 'Suite',
                'precio_noche' => 380000,
                'estado' => 'ocupada'
            ],
            [
                'numero' => '304',
                'tipo' => 'Familiar',
                'precio_noche' => 480000,
                'estado' => 'libre'
            ],
        ];

        foreach ($habitaciones as $habitacion) {
            Habitacion::create($habitacion);
        }
    }
}