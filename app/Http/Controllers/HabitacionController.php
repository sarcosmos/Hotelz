<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Habitacion;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class HabitacionController extends Controller
{
    public function index()
    {
        $habitaciones = Habitacion::all()->map(function ($habitacion) {
            return [
                'id' => $habitacion->id,
                'numero' => $habitacion->numero,
                'tipo' => $habitacion->tipo,
                'precio_noche' => $habitacion->precio_noche,
                'precio_formateado' => $habitacion->precio_formateado,
                'estado' => $habitacion->estado,
                'estado_formateado' => $habitacion->estado_formateado,
                'disponible' => $habitacion->disponible,
                'caracteristicas' => $habitacion->caracteristicas
            ];
        });

        return Inertia::render('habitacion/Index', [
            'habitaciones' => $habitaciones
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return redirect()->route('habitaciones.index')
                ->with('error', 'Habitación no encontrada');
        }

        $habitacionData = [
            'id' => $habitacion->id,
            'numero' => $habitacion->numero,
            'tipo' => $habitacion->tipo,
            'precio_noche' => $habitacion->precio_noche,
            'precio_formateado' => $habitacion->precio_formateado,
            'estado' => $habitacion->estado,
            'estado_formateado' => $habitacion->estado_formateado,
            'disponible' => $habitacion->disponible,
            'caracteristicas' => $habitacion->caracteristicas
        ];

        return Inertia::render('habitacion/Edit', [
            'habitacion' => $habitacionData
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return response()->json([
                'success' => false,
                'message' => 'Habitación no encontrada'
            ], 404);
        }

        $habitacionData = [
            'id' => $habitacion->id,
            'numero' => $habitacion->numero,
            'tipo' => $habitacion->tipo,
            'precio_noche' => $habitacion->precio_noche,
            'precio_formateado' => $habitacion->precio_formateado,
            'estado' => $habitacion->estado,
            'estado_formateado' => $habitacion->estado_formateado,
            'disponible' => $habitacion->disponible,
            'caracteristicas' => $habitacion->caracteristicas
        ];

        return response()->json([
            'success' => true,
            'data' => $habitacionData
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return redirect()->route('habitaciones.index')
                ->with('error', 'Habitación no encontrada');
        }

        $validator = Validator::make($request->all(), [
            'numero' => 'sometimes|required|string|max:255|unique:habitaciones,numero,' . $id,
            'tipo' => 'sometimes|required|string|max:255',
            'precio_noche' => 'sometimes|required|numeric|min:0',
            'estado' => 'sometimes|required|in:libre,ocupada,mantenimiento'
        ]);

        if ($validator->fails()) {
            return redirect()->route('habitaciones.edit', $id)
                ->withErrors($validator)
                ->with('error', 'Error al actualizar la habitación');
        }

        $habitacion->update($validator->validated());

        return redirect()->route('habitaciones.index')
            ->with('success', 'Habitación actualizada exitosamente');
    }

    /**
     * Change room status.
     */
    public function cambiarEstado(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'estado' => 'required|in:libre,ocupada,mantenimiento'
        ]);

        if ($validator->fails()) {
            return redirect()->route('habitaciones.index')
                ->withErrors($validator)
                ->with('error', 'Error al cambiar el estado');
        }

        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return redirect()->route('habitaciones.index')
                ->with('error', 'Habitación no encontrada');
        }

        $habitacion->update(['estado' => $request->estado]);

        return redirect()->route('habitaciones.index')
            ->with('success', 'Estado de la habitación actualizado exitosamente');
    }
}
