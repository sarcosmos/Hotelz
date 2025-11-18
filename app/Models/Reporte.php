<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reporte extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'tipo',
        'fecha_inicio',
        'fecha_fin',
        'parametros',
        'usuario_id',
    ];

    protected $casts = [
        'parametros' => 'array',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    /**
     * Tipos de reportes disponibles
     */
    public static function getTipos()
    {
        return [
            'ventas' => 'Reporte de Ventas',
            'ocupacion' => 'Reporte de Ocupación',
            'clientes' => 'Reporte de Clientes',
            'contable' => 'Reporte Contable',
        ];
    }

    /**
     * Get the user that owns the reporte.
     */
    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}