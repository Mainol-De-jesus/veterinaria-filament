<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultaPdfController;
use App\Models\Vacunacion;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/consultas/{consulta}/pdf', [ConsultaPdfController::class, 'show'])
    ->name('consultas.pdf');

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

