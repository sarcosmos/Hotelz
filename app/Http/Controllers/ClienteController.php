<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index(){
        $clientes = Cliente::latest()->get();
        return Inertia::render('cliente/Index', compact('clientes'));
    }

    public function create(){
        return Inertia::render('cliente/Create', []);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'documento' => 'required|numeric|digits_between:1,10|unique:clientes,documento',
            'correo' => 'required|email|max:255',
            'telefono' => 'required|numeric|digits:10',
            'direccion' => 'required|string|max:500',
        ], [
            // Mensajes personalizados
            'nombre.required' => 'El nombre es obligatorio.',
            'documento.required' => 'El documento es obligatorio.',
            'documento.numeric' => 'El documento debe ser un número.',
            'documento.digits_between' => 'El documento debe tener entre 1 y 10 dígitos sin comas o puntos',
            'documento.unique' => 'Este documento ya está registrado.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo debe ser una dirección válida.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.numeric' => 'El teléfono debe ser un número.',
            'telefono.digits' => 'El teléfono debe tener 10 dígitos.',
            'direccion.required' => 'La dirección es obligatoria.',
        ]);

        Cliente::create($validated);

        return redirect()->route('clientes.index')->with('message', 'Cliente creado exitosamente.');
    }

    public function edit(Cliente $cliente){
        return Inertia::render('cliente/Edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente){
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'documento' => 'required|numeric|digits_between:1,10|unique:clientes,documento,' . $cliente->id,
            'correo' => 'required|email|max:255',
            'telefono' => 'required|numeric|digits:10',
            'direccion' => 'required|string|max:500',
        ], [
            // Mensajes personalizados
            'nombre.required' => 'El nombre es obligatorio.',
            'documento.required' => 'El documento es obligatorio.',
            'documento.numeric' => 'El documento debe ser un número.',
            'documento.digits_between' => 'El documento debe tener entre 1 y 10 dígitos sin comas o puntos',
            'documento.unique' => 'Este documento ya está registrado.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo debe ser una dirección válida.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.numeric' => 'El teléfono debe ser un número.',
            'telefono.digits' => 'El teléfono debe tener 10 dígitos.',
            'direccion.required' => 'La dirección es obligatoria.',
        ]); 

        // Usar el array validado directamente
        $cliente->update($validated);

        return redirect()->route('clientes.index')->with('message', 'Cliente editado exitosamente.');
    }

    public function destroy(Cliente $cliente){
        $cliente -> delete();
        return redirect() -> route('clientes.index') -> with('message', 'Cliente eleminado Exitosamente');
    }
}

