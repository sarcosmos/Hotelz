<?php

namespace Database\Factories;

use App\Models\Factura;
use App\Models\Reserva;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacturaFactory extends Factory
{
    protected $model = Factura::class;

    public function definition(): array
    {
        $subtotal = $this->faker->randomFloat(2, 100, 1000);
        $impuestos = $subtotal * 0.16; // 16% de impuestos

        return [
            'reserva_id' => Reserva::factory(),
            'fecha_emision' => $this->faker->date(),
            'subtotal' => $subtotal,
            'impuestos' => $impuestos,
            'total' => $subtotal + $impuestos,
            'metodo_pago' => $this->faker->randomElement(['tarjeta', 'efectivo', 'transferencia']),
            'estado' => $this->faker->randomElement(['pendiente', 'pagada', 'cancelada']),
        ];
    }
}
