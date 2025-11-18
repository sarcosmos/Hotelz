<?php

namespace App\Http\Controllers;

use App\Models\LibroDiario;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LibroDiarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = LibroDiario::query();

        // Filtros
        if ($request->has('fecha_inicio') && $request->fecha_inicio) {
            $fechaFin = $request->fecha_fin ?? $request->fecha_inicio;
            $query->porFecha($request->fecha_inicio, $fechaFin);
        }

        if ($request->has('cuenta') && $request->cuenta) {
            $query->porCuenta($request->cuenta);
        }

        if ($request->has('tipo') && $request->tipo) {
            $query->porTipo($request->tipo);
        }

        // Ordenamiento
        $registros = $query->orderBy('fecha', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->paginate(20)
                          ->withQueryString();

        // Totales
        $totalDebe = $query->clone()->porTipo('debe')->sum('monto');
        $totalHaber = $query->clone()->porTipo('haber')->sum('monto');
        $diferencia = $totalDebe - $totalHaber;

        // Cuentas disponibles para filtro
        $cuentas = LibroDiario::distinct()->pluck('cuenta');

        return Inertia::render('libroDiario/Index', [
            'registros' => $registros,
            'filters' => $request->only(['fecha_inicio', 'fecha_fin', 'cuenta', 'tipo']),
            'totales' => [
                'debe' => $totalDebe,
                'haber' => $totalHaber,
                'diferencia' => $diferencia,
            ],
            'cuentas' => $cuentas,
        ]);
    }

    /**
     * Exportar a PDF.
     */
    public function exportarPdf(Request $request)
    {
        // Convertir fechas de formato d/m/Y a Y-m-d si es necesario
        $fechaInicio = $request->fecha_inicio;
        $fechaFin = $request->fecha_fin;
    
        if ($fechaInicio && str_contains($fechaInicio, '/')) {
            $fechaInicio = Carbon::createFromFormat('d/m/Y', $fechaInicio)->format('Y-m-d');
        }
    
        if ($fechaFin && str_contains($fechaFin, '/')) {
            $fechaFin = Carbon::createFromFormat('d/m/Y', $fechaFin)->format('Y-m-d');
        }
    
        $query = LibroDiario::query();
    
        // Aplicar filtros
        if ($fechaInicio) {
            $query->whereDate('fecha', '>=', $fechaInicio);
        }
    
        if ($fechaFin) {
            $query->whereDate('fecha', '<=', $fechaFin);
        }
    
        if ($request->cuenta) {
            $query->where('cuenta', 'like', '%' . $request->cuenta . '%');
        }
    
        if ($request->tipo) {
            $query->where('tipo', $request->tipo);
        }
    
        // Obtener TODOS los registros sin paginación
        $registros = $query->orderBy('fecha', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->get();
    
        // Calcular totales
        $totales = [
            'debe' => $query->clone()->where('tipo', 'debe')->sum('monto'),
            'haber' => $query->clone()->where('tipo', 'haber')->sum('monto'),
        ];
        
        $totales['diferencia'] = $totales['debe'] - $totales['haber'];
    
        $data = [
            'registros' => $registros,
            'totales' => $totales,
            'filters' => $request->all(),
        ];
    
        $pdf = Pdf::loadView('libro-diario.pdf', $data)
                  ->setPaper('a4', 'landscape')
                  ->setOptions([
                      'defaultFont' => 'sans-serif',
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled' => true,
                  ]);
    
        $filename = 'libro-diario-' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
}