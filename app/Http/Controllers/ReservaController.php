<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\Habitacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $reservas = Reserva::with(['cliente', 'habitacion'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    
        $clientes = Cliente::select('id', 'nombre')->get();
        
        $estados = [
            'pendiente' => 'Pendiente',
            'confirmada' => 'Confirmada', 
            'activa' => 'Activa',
            'completada' => 'Completada',
            'cancelada' => 'Cancelada',
        ];
    
        return Inertia::render('reserva/Index', [
            'reservas' => $reservas,
            'clientes' => $clientes,
            'estados' => $estados,
            'filters' => $request->only(['cliente_id', 'estado', 'fecha_desde', 'fecha_hasta'])
        ]);
    }

    public function create()
    {
        $clientes = Cliente::all();
        
        // CORREGIDO: Usar los mismos campos que en tu vista de habitaciones
        $habitaciones = Habitacion::where('estado', 'libre')->get();
        
        $estados = [
            'pendiente' => 'Pendiente',
            'confirmada' => 'Confirmada', 
            'activa' => 'Activa',
            'completada' => 'Completada',
            'cancelada' => 'Cancelada',
        ];
    
        return Inertia::render('reserva/Create', [
            'clientes' => $clientes,
            'habitaciones' => $habitaciones,
            'estados' => $estados,
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'habitacion_id' => 'required|exists:habitaciones,id',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|in:pendiente,confirmada,activa,completada,cancelada',
        ]);
    
        // Aquí tu lógica para crear la reserva
        Reserva::create($validated);
    
        return redirect()->route('reservas.index')
            ->with('success', 'Reserva creada exitosamente.');
    }

    public function edit(Reserva $reserva)
    {
        // Cargar relaciones necesarias
        $reserva->load(['cliente', 'habitacion']);
        
        $clientes = Cliente::all();
        $habitaciones = Habitacion::where('estado', 'libre')
            ->orWhere('id', $reserva->habitacion_id) // Incluir la habitación actual aunque no esté libre
            ->get();
            
        $estados = [
            'pendiente' => 'Pendiente',
            'confirmada' => 'Confirmada', 
            'activa' => 'Activa',
            'completada' => 'Completada',
            'cancelada' => 'Cancelada',
        ];

        return Inertia::render('reserva/Edit', [
            'reserva' => $reserva,
            'clientes' => $clientes,
            'habitaciones' => $habitaciones,
            'estados' => $estados,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reserva $reserva)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'habitacion_id' => 'required|exists:habitaciones,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|in:pendiente,confirmada,activa,completada,cancelada',
        ]);

        try {
            DB::beginTransaction();

            // Verificar disponibilidad (excluyendo la reserva actual)
            $habitacionOcupada = Reserva::where('habitacion_id', $validated['habitacion_id'])
                ->where('id', '!=', $reserva->id)
                ->where('estado', '!=', 'cancelada')
                ->where(function($query) use ($validated) {
                    $query->whereBetween('fecha_inicio', [$validated['fecha_inicio'], $validated['fecha_fin']])
                          ->orWhereBetween('fecha_fin', [$validated['fecha_inicio'], $validated['fecha_fin']])
                          ->orWhere(function($q) use ($validated) {
                              $q->where('fecha_inicio', '<=', $validated['fecha_inicio'])
                                ->where('fecha_fin', '>=', $validated['fecha_fin']);
                          });
                })
                ->exists();

            if ($habitacionOcupada) {
                return back()->withErrors([
                    'habitacion_id' => 'La habitación no está disponible en las fechas seleccionadas.'
                ]);
            }

            $reserva->update($validated);

            DB::commit();

            return redirect()->route('reservas.index')
                ->with('success', 'Reserva actualizada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors([
                'error' => 'Error al actualizar la reserva: ' . $e->getMessage()
            ]);
        }
    }

    public function destroy(Reserva $reserva)
    {
        try {
            // Eliminar la reserva
            $reserva->delete();

            return redirect()->route('reservas.index')
                ->with('success', 'Reserva eliminada correctamente.');
                
        } catch (\Exception $e) {
            return redirect()->route('reservas.index')
                ->with('error', 'No se pudo eliminar la reserva: ' . $e->getMessage());
        }
    }

}
