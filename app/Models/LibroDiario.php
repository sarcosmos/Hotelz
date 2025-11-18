<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibroDiario extends Model
{
    use HasFactory;

    protected $table = 'libro_diario';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fecha',
        'cuenta',
        'descripcion',
        'tipo',
        'monto',
        'referencia',
        'modulo_origen',
        'registro_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
    ];

    /**
     * Scope para filtrar por fecha.
     */
    public function scopePorFecha($query, $fechaInicio, $fechaFin = null)
    {
        if ($fechaFin) {
            return $query->whereBetween('fecha', [$fechaInicio, $fechaFin]);
        }
        return $query->where('fecha', $fechaInicio);
    }

    /**
     * Scope para filtrar por tipo (debe/haber).
     */
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope para filtrar por cuenta.
     */
    public function scopePorCuenta($query, $cuenta)
    {
        return $query->where('cuenta', $cuenta);
    }

    /**
     * Obtener el total del debe para un período.
     */
    public static function totalDebe($fechaInicio = null, $fechaFin = null)
    {
        $query = self::porTipo('debe');
        
        if ($fechaInicio) {
            $query->porFecha($fechaInicio, $fechaFin);
        }
        
        return $query->sum('monto');
    }

    /**
     * Obtener el total del haber para un período.
     */
    public static function totalHaber($fechaInicio = null, $fechaFin = null)
    {
        $query = self::porTipo('haber');
        
        if ($fechaInicio) {
            $query->porFecha($fechaInicio, $fechaFin);
        }
        
        return $query->sum('monto');
    }
}