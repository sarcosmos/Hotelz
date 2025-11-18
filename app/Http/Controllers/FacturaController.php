<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Reserva;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class FacturaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facturas = Factura::with('reserva')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('factura/Index', [
            'facturas' => $facturas,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $reservas = Reserva::whereDoesntHave('factura')
            ->with(['habitacion', 'cliente']) // Incluir relaciones si las necesitas
            ->get()
            ->map(function ($reserva) {
                // Agregar el total_formateado a cada reserva
                $reserva->total_reserva = $reserva->total ?? 0; // Ajusta según tu campo de total en reservas
                return $reserva;
            });
    
        return Inertia::render('factura/Create', [
            'reservas' => $reservas,
            'metodosPago' => ['efectivo', 'tarjeta_credito', 'tarjeta_debito', 'transferencia'],
            'estados' => ['pagada'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reserva_id' => 'required|exists:reservas,id|unique:facturas,reserva_id',
            'fecha_emision' => 'required|date',
            'subtotal' => 'required|numeric|min:0',
            'impuestos' => 'required|numeric|min:0',
            'metodo_pago' => 'required|string|max:255',
            'estado' => 'required|string|max:255',
        ]);

        // Calcular total automáticamente
        $validated['total'] = $validated['subtotal'] + $validated['impuestos'];

        Factura::create($validated);

        return redirect()->route('facturas.index')
            ->with('success', 'Factura creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Factura $factura)
    {
        $factura->load('reserva');

        return Inertia::render('factura/Show', [
            'factura' => $factura,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Factura $factura)
    {
        $factura->load('reserva');
        $reservas = Reserva::all();

        return Inertia::render('factura/Edit', [
            'factura' => $factura,
            'reservas' => $reservas,
            'metodosPago' => ['efectivo', 'tarjeta_credito', 'tarjeta_debito', 'transferencia'],
            'estados' => ['pagada'],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Factura $factura)
    {
        $validated = $request->validate([
            'reserva_id' => 'required|exists:reservas,id|unique:facturas,reserva_id,' . $factura->id,
            'fecha_emision' => 'required|date',
            'subtotal' => 'required|numeric|min:0',
            'impuestos' => 'required|numeric|min:0',
            'metodo_pago' => 'required|string|max:255',
            'estado' => 'required|string|max:255',
        ]);

        // Calcular total automáticamente
        $validated['total'] = $validated['subtotal'] + $validated['impuestos'];

        $factura->update($validated);

        return redirect()->route('facturas.index')
            ->with('success', 'Factura actualizada correctamente.');
    }
    public function descargarPDF(Factura $factura)
    {
        $factura->load('reserva');

        $data = [
            'factura' => $factura,
            'fecha' => now()->format('d/m/Y'),
        ];

        $pdf = Pdf::loadView('factura.pdf', $data);

        return $pdf->download("factura-{$factura->id}.pdf");
    }

    /**
     * Ver PDF en el navegador
     */
    public function verPDF(Factura $factura)
    {
        $factura->load('reserva');

        $data = [
            'factura' => $factura,
            'fecha' => now()->format('d/m/Y'),
        ];

        $pdf = Pdf::loadView('factura.pdf', $data);

        return $pdf->stream("factura-{$factura->id}.pdf");
    }

}
