<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use App\Models\Reserva;
use App\Models\Factura;
use App\Models\Habitacion;
use App\Models\LibroDiario;
use App\Models\Cliente;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth; 

class ReporteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reportes = Reporte::with('usuario')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('reporte/Index', [
            'reportes' => $reportes,
            'tipos' => Reporte::getTipos(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('reporte/Create', [
            'tipos' => Reporte::getTipos(),
        ]);
    }

    /**
     * Generar reporte de ventas
     */
    public function generarVentas(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = Carbon::parse($request->fecha_inicio);
        $fechaFin = Carbon::parse($request->fecha_fin);

        // Datos para el reporte
        $facturas = Factura::with('reserva.cliente')
            ->whereBetween('fecha_emision', [$fechaInicio, $fechaFin])
            ->get();

        $totales = [
            'total_ventas' => $facturas->sum('total'),
            'total_subtotal' => $facturas->sum('subtotal'),
            'total_impuestos' => $facturas->sum('impuestos'),
            'cantidad_facturas' => $facturas->count(),
            'facturas_pagadas' => $facturas->where('estado', 'pagado')->count(),
            'facturas_pendientes' => $facturas->where('estado', 'pendiente')->count(),
        ];

        // Métodos de pago
        $metodosPago = $facturas->groupBy('metodo_pago')->map(function($group) {
            return [
                'cantidad' => $group->count(),
                'total' => $group->sum('total'),
                'pagadas' => $group->where('estado', 'pagado')->count(),
                'pendientes' => $group->where('estado', 'pendiente')->count(),
            ];
        });

        // Guardar reporte
        $reporte = Reporte::create([
            'nombre' => 'Reporte de Ventas ' . $fechaInicio->format('d/m/Y') . ' - ' . $fechaFin->format('d/m/Y'),
            'tipo' => 'ventas',
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'parametros' => $request->all(),
            'usuario_id' => Auth::id(),
        ]);

        return Inertia::render('reporte/Resultado', [
            'reporte' => $reporte,
            'datos' => [
                'facturas' => $facturas,
                'totales' => $totales,
                'metodosPago' => $metodosPago,
                'fechaInicio' => $fechaInicio->format('d/m/Y'),
                'fechaFin' => $fechaFin->format('d/m/Y'),
            ],
            'tipo' => 'ventas',
        ]);
    }

    /**
     * Generar reporte de ocupación
     */
    public function generarOcupacion(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = Carbon::parse($request->fecha_inicio);
        $fechaFin = Carbon::parse($request->fecha_fin);

        $reservas = Reserva::with(['habitacion', 'cliente'])
            ->whereBetween('fecha_inicio', [$fechaInicio, $fechaFin])
            ->get();

        $habitaciones = Habitacion::all();

        // Estadísticas de habitaciones por estado
        $estadosHabitaciones = $habitaciones->groupBy('estado')->map(function($group) {
            return $group->count();
        });

        $estadisticas = [
            'total_reservas' => $reservas->count(),
            'total_habitaciones' => $habitaciones->count(),
            'habitaciones_disponibles' => $habitaciones->where('estado', 'Disponible')->count(),
            'habitaciones_ocupadas' => $habitaciones->where('estado', 'Ocupada')->count(),
            'habitaciones_mantenimiento' => $habitaciones->where('estado', 'Mantenimiento')->count(),
            'tasa_ocupacion' => ($habitaciones->count() > 0) 
                ? round(($habitaciones->where('estado', 'Ocupada')->count() / $habitaciones->count()) * 100, 2)
                : 0,
            'ingreso_total' => $reservas->sum('total'),
        ];

        // Ocupación por tipo de habitación (usando el campo tipo directamente)
        $ocupacionPorTipo = [];
        $tiposHabitacion = ['individual', 'doble', 'suite', 'familiar'];
        
        foreach ($tiposHabitacion as $tipo) {
            $habitacionesTipo = $habitaciones->where('tipo', $tipo);
            $reservasTipo = $reservas->filter(function($reserva) use ($tipo) {
                return $reserva->habitacion && $reserva->habitacion->tipo === $tipo;
            });
            
            $ocupacionPorTipo[] = [
                'tipo' => ucfirst($tipo),
                'total_habitaciones' => $habitacionesTipo->count(),
                'disponibles' => $habitacionesTipo->where('estado', 'Disponible')->count(),
                'ocupadas' => $habitacionesTipo->where('estado', 'Ocupada')->count(),
                'mantenimiento' => $habitacionesTipo->where('estado', 'Mantenimiento')->count(),
                'tasa_ocupacion' => ($habitacionesTipo->count() > 0) 
                    ? round(($habitacionesTipo->where('estado', 'Ocupada')->count() / $habitacionesTipo->count()) * 100, 2)
                    : 0,
                'reservas' => $reservasTipo->count(),
            ];
        }

        $reporte = Reporte::create([
            'nombre' => 'Reporte de Ocupación ' . $fechaInicio->format('d/m/Y') . ' - ' . $fechaFin->format('d/m/Y'),
            'tipo' => 'ocupacion',
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'parametros' => $request->all(),
            'usuario_id' => Auth::id(),
        ]);

        return Inertia::render('reporte/Resultado', [
            'reporte' => $reporte,
            'datos' => [
                'reservas' => $reservas,
                'habitaciones' => $habitaciones,
                'estadisticas' => $estadisticas,
                'ocupacionPorTipo' => $ocupacionPorTipo,
                'estadosHabitaciones' => $estadosHabitaciones,
                'fechaInicio' => $fechaInicio->format('d/m/Y'),
                'fechaFin' => $fechaFin->format('d/m/Y'),
            ],
            'tipo' => 'ocupacion',
        ]);
    }

    /**
     * Generar reporte de clientes
     */
    public function generarClientes(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = Carbon::parse($request->fecha_inicio);
        $fechaFin = Carbon::parse($request->fecha_fin);

        // Obtener clientes con sus reservas en el período
        $clientes = Cliente::with(['reservas' => function($query) use ($fechaInicio, $fechaFin) {
            $query->whereBetween('fecha_inicio', [$fechaInicio, $fechaFin])
                  ->with('habitacion');
        }])->get();

        // Estadísticas de clientes
        $estadisticas = [
            'total_clientes' => $clientes->count(),
            'clientes_con_reservas' => $clientes->filter(function($cliente) {
                return $cliente->reservas->count() > 0;
            })->count(),
            'total_reservas' => $clientes->sum(function($cliente) {
                return $cliente->reservas->count();
            }),
            'ingreso_total_clientes' => $clientes->sum(function($cliente) {
                return $cliente->reservas->sum('total');
            }),
        ];

        // Clientes más frecuentes (top 10)
        $clientesFrecuentes = $clientes->sortByDesc(function($cliente) {
            return $cliente->reservas->count();
        })->take(10);

        // Distribución geográfica (por dirección)
        $clientesPorCiudad = $clientes->groupBy('direccion')->map(function($group, $ciudad) {
            return [
                'ciudad' => $ciudad ?: 'No especificada',
                'cantidad' => $group->count(),
                'reservas' => $group->sum(function($cliente) {
                    return $cliente->reservas->count();
                })
            ];
        })->sortByDesc('cantidad')->values();

        $reporte = Reporte::create([
            'nombre' => 'Reporte de Clientes ' . $fechaInicio->format('d/m/Y') . ' - ' . $fechaFin->format('d/m/Y'),
            'tipo' => 'clientes',
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'parametros' => $request->all(),
            'usuario_id' => Auth::id(),
        ]);

        return Inertia::render('reporte/Resultado', [
            'reporte' => $reporte,
            'datos' => [
                'clientes' => $clientes,
                'estadisticas' => $estadisticas,
                'clientesFrecuentes' => $clientesFrecuentes,
                'clientesPorCiudad' => $clientesPorCiudad,
                'fechaInicio' => $fechaInicio->format('d/m/Y'),
                'fechaFin' => $fechaFin->format('d/m/Y'),
            ],
            'tipo' => 'clientes',
        ]);
    }

    /**
     * Generar reporte contable
     */
    public function generarContable(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = Carbon::parse($request->fecha_inicio);
        $fechaFin = Carbon::parse($request->fecha_fin);

        $registros = LibroDiario::whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->orderBy('fecha', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $totales = [
            'debe' => $registros->where('tipo', 'debe')->sum('monto'),
            'haber' => $registros->where('tipo', 'haber')->sum('monto'),
            'diferencia' => $registros->where('tipo', 'debe')->sum('monto') - $registros->where('tipo', 'haber')->sum('monto'),
            'total_registros' => $registros->count(),
        ];

        // Resumen por cuenta
        $resumenCuentas = $registros->groupBy('cuenta')->map(function($group, $cuenta) {
            return [
                'debe' => $group->where('tipo', 'debe')->sum('monto'),
                'haber' => $group->where('tipo', 'haber')->sum('monto'),
                'saldo' => $group->where('tipo', 'debe')->sum('monto') - $group->where('tipo', 'haber')->sum('monto'),
                'cantidad' => $group->count(),
            ];
        });

        $reporte = Reporte::create([
            'nombre' => 'Reporte Contable ' . $fechaInicio->format('d/m/Y') . ' - ' . $fechaFin->format('d/m/Y'),
            'tipo' => 'contable',
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'parametros' => $request->all(),
            'usuario_id' => Auth::id(),
        ]);

        return Inertia::render('reporte/Resultado', [
            'reporte' => $reporte,
            'datos' => [
                'registros' => $registros,
                'totales' => $totales,
                'resumenCuentas' => $resumenCuentas,
                'fechaInicio' => $fechaInicio->format('d/m/Y'),
                'fechaFin' => $fechaFin->format('d/m/Y'),
            ],
            'tipo' => 'contable',
        ]);
    }

    /**
     * Exportar reporte a PDF
     */
    public function exportarPdf($id, $tipo)
    {
        $reporte = Reporte::findOrFail($id);
        
        // Regenerar datos del reporte según el tipo
        $fechaInicio = Carbon::parse($reporte->fecha_inicio);
        $fechaFin = Carbon::parse($reporte->fecha_fin);

        $data = [
            'reporte' => $reporte,
            'fechaInicio' => $fechaInicio->format('d/m/Y'),
            'fechaFin' => $fechaFin->format('d/m/Y'),
        ];

        // Lógica específica para cada tipo de reporte
        switch ($tipo) {
            case 'ventas':
                $facturas = Factura::with('reserva.cliente')
                    ->whereBetween('fecha_emision', [$fechaInicio, $fechaFin])
                    ->get();
                
                $data['facturas'] = $facturas;
                $data['totales'] = [
                    'total_ventas' => $facturas->sum('total'),
                    'cantidad_facturas' => $facturas->count(),
                ];
                $view = 'reporte.pdf.ventas';
                break;

            case 'ocupacion':
                $reservas = Reserva::with(['habitacion', 'cliente'])
                    ->whereBetween('fecha_inicio', [$fechaInicio, $fechaFin])
                    ->get();
                
                $data['reservas'] = $reservas;
                $data['estadisticas'] = [
                    'total_reservas' => $reservas->count(),
                    'ingreso_total' => $reservas->sum('total'),
                ];
                $view = 'reporte.pdf.ocupacion';
                break;

            case 'clientes':
                $clientes = Cliente::with(['reservas' => function($query) use ($fechaInicio, $fechaFin) {
                    $query->whereBetween('fecha_inicio', [$fechaInicio, $fechaFin]);
                }])->get();
                
                $data['clientes'] = $clientes;
                $data['estadisticas'] = [
                    'total_clientes' => $clientes->count(),
                    'clientes_con_reservas' => $clientes->filter(function($cliente) {
                        return $cliente->reservas->count() > 0;
                    })->count(),
                ];
                $view = 'reporte.pdf.cliente';
                break;

            case 'contable':
                $registros = LibroDiario::whereBetween('fecha', [$fechaInicio, $fechaFin])->get();
                $data['registros'] = $registros;
                $data['totales'] = [
                    'debe' => $registros->where('tipo', 'debe')->sum('monto'),
                    'haber' => $registros->where('tipo', 'haber')->sum('monto'),
                ];
                $view = 'reporte.pdf.contable';
                break;

            default:
                abort(404, 'Tipo de reporte no válido');
        }

        $pdf = Pdf::loadView($view, $data)
                  ->setPaper('a4', 'portrait')
                  ->setOptions([
                      'defaultFont' => 'sans-serif',
                  ]);

        $filename = 'reporte-' . $tipo . '-' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
}