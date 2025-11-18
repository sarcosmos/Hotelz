<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\LibroDiarioController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');



Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cliente', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/cliente/create', [ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/cliente', [ClienteController::class, 'store'])->name('clientes.store');
    Route::get('/cliente/{cliente}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
    Route::put('/cliente/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/cliente/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/habitacion', [HabitacionController::class, 'index'])->name('habitaciones.index');
    Route::get('/habitacion/{habitacion}/edit', [HabitacionController::class, 'edit'])->name('habitaciones.edit');
    Route::put('/habitacion/{habitacion}', [HabitacionController::class, 'update'])->name('habitaciones.update');
    Route::patch('/habitacion/{habitacion}/cambiar-estado', [HabitacionController::class, 'cambiarEstado'])->name('habitaciones.cambiar-estado');
    Route::get('/habitacion/{habitacion}', [HabitacionController::class, 'show'])->name('habitaciones.show');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Listado y creación
    Route::get('/reserva', [ReservaController::class, 'index'])->name('reservas.index');
    Route::get('/reserva/create', [ReservaController::class, 'create'])->name('reservas.create');
    Route::post('/reserva', [ReservaController::class, 'store'])->name('reservas.store');

    // Edición y actualización
    Route::get('/reserva/{reserva}/edit', [ReservaController::class, 'edit'])->name('reservas.edit');
    Route::put('/reserva/{reserva}', [ReservaController::class, 'update'])->name('reservas.update');

    // Eliminación
    Route::delete('/reserva/{reserva}', [ReservaController::class, 'destroy'])->name('reservas.destroy');

});

Route::middleware('auth', 'verified')->group(function () {
    Route::get('/factura', [FacturaController::class, 'index'])->name('facturas.index');
    Route::get('/factura/create', [FacturaController::class, 'create'])->name('facturas.create');
    Route::post('/factura', [FacturaController::class, 'store'])->name('facturas.store');

    // Rutas para PDF
    Route::get('/factura/{factura}/pdf', [FacturaController::class, 'descargarPDF'])->name('facturas.pdf');
    Route::get('/factura/{factura}/ver-pdf', [FacturaController::class, 'verPDF'])->name('facturas.ver-pdf');

    // Grupo de rutas para Libro Diario
    Route::prefix('libroDiario')->group(function () {
        Route::get('/', [LibroDiarioController::class, 'index'])->name('libro-diario.index');
        Route::get('/exportar-pdf', [LibroDiarioController::class, 'exportarPDF'])->name('libro-diario.exportar-pdf');
    });

// Rutas del módulo de reportes
Route::middleware('auth', 'verified')->group(function () {
    // Reportes
    Route::get('/reporte', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reporte/create', [ReporteController::class, 'create'])->name('reportes.create');

    // Generar reportes específicos
    Route::post('/reporte/ventas', [ReporteController::class, 'generarVentas'])->name('reportes.generar-ventas');
    Route::post('/reporte/ocupacion', [ReporteController::class, 'generarOcupacion'])->name('reportes.generar-ocupacion');
    Route::post('/reporte/contable', [ReporteController::class, 'generarContable'])->name('reportes.generar-contable');
    // AÑADIR ESTA RUTA:
    Route::post('/reporte/clientes', [ReporteController::class, 'generarClientes'])->name('reportes.generar-clientes');

    // Exportar PDF
    Route::get('/reporte/{id}/exportar-pdf/{tipo}', [ReporteController::class, 'exportarPdf'])->name('reportes.exportar-pdf');
});

});

require __DIR__ . '/settings.php';
