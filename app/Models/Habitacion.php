<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    use HasFactory;

    protected $table = 'habitaciones';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'numero',
        'tipo',
        'precio_noche',
        'estado'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'precio_noche' => 'decimal:2',
    ];

    /**
     * Get the estado attribute in a formatted way.
     */
    public function getEstadoFormateadoAttribute()
    {
        return match($this->estado) {
            'libre' => 'Disponible',
            'ocupada' => 'Ocupada',
            'mantenimiento' => 'En Mantenimiento',
            default => $this->estado
        };
    }

    /**
     * Check if room is available for reservation.
     */
    public function getDisponibleAttribute()
    {
        return $this->estado === 'libre';
    }

    /**
     * Get the price formatted with currency.
     */
    public function getPrecioFormateadoAttribute()
    {
        return '$' . number_format($this->precio_noche, 0, ',', '.');
    }

    /**
     * Get features by room type.
     */
    public function getCaracteristicasAttribute()
    {
        $caracteristicasBase = ['WIFI', 'TV', 'Baño privado'];
        
        $caracteristicasAdicionales = match(true) {
            str_contains($this->tipo, 'Suite') => ['Aire acondicionado', 'Mini bar', 'Vista al mar'],
            str_contains($this->tipo, 'Familiar') => ['Aire acondicionado', 'Cama extra', 'Terraza'],
            str_contains($this->tipo, 'Doble') => ['Aire acondicionado', 'Caja fuerte'],
            default => []
        };

        return array_merge($caracteristicasBase, $caracteristicasAdicionales);
    }
}
