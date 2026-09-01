<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultaPdfController;
use App\Http\Controllers\FacturaPdfController;
use App\Http\Controllers\MascotaPdfController;
use App\Models\Vacunacion;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/consultas/{consulta}/pdf', [ConsultaPdfController::class, 'show'])
    ->name('consultas.pdf');

Route::get('/facturas/{factura}/pdf', [FacturaPdfController::class, 'show'])
    ->name('facturas.pdf');

Route::get('/mascotas/{mascota}/carnet-vacunas-pdf', [MascotaPdfController::class, 'carnetVacunas'])
    ->name('mascotas.carnet-vacunas-pdf');

Route::get('/mascotas/{mascota}/ficha-clinica-pdf', [MascotaPdfController::class, 'fichaClinica'])
    ->name('mascotas.ficha-clinica-pdf');

    Route::get('/confirmar-vacuna/{token}', function ($token) {

            $vac = Vacunacion::where('token_confirmacion', $token)->firstOrFail();

            $vac->update([
                'confirmado' => true,
                'fecha_confirmacion' => now(),
                'metodo_confirmacion' => 'web',
                'estado_vacuna' => 'confirmada'
            ]);

            return view('confirmacion-exitosa');

        })->name('confirmar.vacuna');

