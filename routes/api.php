<?php

use App\Http\Controllers\EventoCalendarioController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/calendario', [EventoCalendarioController::class, 'index']);
    Route::post('/calendario', [EventoCalendarioController::class, 'store']);
    Route::put('/calendario/{evento}', [EventoCalendarioController::class, 'update']);
    Route::delete('/calendario/{evento}', [EventoCalendarioController::class, 'destroy']);
});
