<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Factura extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'reserva_id',
        'fecha_emision',
        'subtotal',
        'impuestos',
        'total',
        'metodo_pago',
        'estado',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha_emision' => 'date',
        'subtotal' => 'decimal:2',
        'impuestos' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Get the reserva that owns the factura.
     */
    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    /**
     * Scope para facturas pendientes.
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    /**
     * Scope para facturas pagadas.
     */
    public function scopePagadas($query)
    {
        return $query->where('estado', 'pagada');
    }

    /**
     * Scope para facturas por fecha.
     */
    public function scopePorFecha($query, $fecha)
    {
        return $query->where('fecha_emision', $fecha);
    }

    /**
     * Calcular total automáticamente.
     */
    public function calcularTotal(): void
    {
        $this->total = $this->subtotal + $this->impuestos;
    }

    protected static function booted()
    {
        static::created(function ($factura) {
            // Registrar en libro diario cuando se crea una factura
            $factura->registrarEnLibroDiario();
        });

        static::updated(function ($factura) {
            // Si el estado cambia a "pagada", registrar el pago
            if ($factura->isDirty('estado') && $factura->estado === 'pagada') {
                $factura->registrarPagoEnLibroDiario();
            }
        });
    }

    /**
     * Registrar la factura en el libro diario.
     */
    public function registrarEnLibroDiario()
    {
        // Asiento de debe - Cuentas por cobrar
        \App\Models\LibroDiario::create([
            'fecha' => $this->fecha_emision,
            'cuenta' => 'Cuentas por Cobrar',
            'descripcion' => 'Factura #' . $this->id . ' - Reserva #' . $this->reserva_id,
            'tipo' => 'debe',
            'monto' => $this->total,
            'referencia' => 'FACT-' . $this->id,
            'modulo_origen' => 'facturas',
            'registro_id' => $this->id,
        ]);

        // Asiento de haber - Ingresos por servicios
        \App\Models\LibroDiario::create([
            'fecha' => $this->fecha_emision,
            'cuenta' => 'Ingresos por Servicios',
            'descripcion' => 'Factura #' . $this->id . ' - Reserva #' . $this->reserva_id,
            'tipo' => 'haber',
            'monto' => $this->subtotal,
            'referencia' => 'FACT-' . $this->id,
            'modulo_origen' => 'facturas',
            'registro_id' => $this->id,
        ]);

        // Asiento de haber - Impuestos por pagar
        if ($this->impuestos > 0) {
            \App\Models\LibroDiario::create([
                'fecha' => $this->fecha_emision,
                'cuenta' => 'Impuestos por Pagar',
                'descripcion' => 'IVA Factura #' . $this->id,
                'tipo' => 'haber',
                'monto' => $this->impuestos,
                'referencia' => 'FACT-' . $this->id,
                'modulo_origen' => 'facturas',
                'registro_id' => $this->id,
            ]);
        }
    }

    /**
     * Registrar el pago de la factura en el libro diario.
     */
    public function registrarPagoEnLibroDiario()
    {
        // Cuando se paga la factura, se reversa la cuenta por cobrar
        \App\Models\LibroDiario::create([
            'fecha' => now(),
            'cuenta' => 'Cuentas por Cobrar',
            'descripcion' => 'Pago Factura #' . $this->id,
            'tipo' => 'haber',
            'monto' => $this->total,
            'referencia' => 'PAGO-FACT-' . $this->id,
            'modulo_origen' => 'facturas',
            'registro_id' => $this->id,
        ]);

        // Y se registra el ingreso en caja/bancos según el método de pago
        $cuentaPago = $this->getCuentaPorMetodoPago();

        \App\Models\LibroDiario::create([
            'fecha' => now(),
            'cuenta' => $cuentaPago,
            'descripcion' => 'Pago Factura #' . $this->id . ' - ' . $this->metodo_pago,
            'tipo' => 'debe',
            'monto' => $this->total,
            'referencia' => 'PAGO-FACT-' . $this->id,
            'modulo_origen' => 'facturas',
            'registro_id' => $this->id,
        ]);
    }

    /**
     * Obtener la cuenta contable según el método de pago.
     */
    private function getCuentaPorMetodoPago()
    {
        return match($this->metodo_pago) {
            'efectivo' => 'Caja',
            'tarjeta_credito', 'tarjeta_debito' => 'Bancos',
            'transferencia' => 'Bancos',
            default => 'Otros Ingresos',
        };
    }
}