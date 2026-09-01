<?php

namespace App\Http\Controllers;

use App\Models\EventoCalendario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventoCalendarioController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|between:1,12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = $validated['month'] ?? now()->month;
        $year = $validated['year'] ?? now()->year;

        return EventoCalendario::with(['mascota', 'cliente'])
            ->whereMonth('fecha', $month)
            ->whereYear('fecha', $year)
            ->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mascota_id' => 'required|exists:mascotas,id_mascota',
            'cliente_id' => 'required|exists:clientes,id_cliente',
            'tipo'       => 'required|string|max:100',
            'titulo'     => 'required|string|max:255',
            'fecha'      => 'required|date',
            'hora'       => 'nullable',
            'estado'     => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $evento = EventoCalendario::create([
            ...$validated,
            'usuario_id' => Auth::id(),
        ]);

        return response()->json($evento, 201);
    }

    public function update(Request $request, EventoCalendario $evento)
    {
        $validated = $request->validate([
            'mascota_id' => 'sometimes|exists:mascotas,id_mascota',
            'cliente_id' => 'sometimes|exists:clientes,id_cliente',
            'tipo'       => 'sometimes|string|max:100',
            'titulo'     => 'sometimes|string|max:255',
            'fecha'      => 'sometimes|date',
            'hora'       => 'nullable',
            'estado'     => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $evento->update($validated);
        return response()->json($evento);
    }

    public function destroy(EventoCalendario $evento)
    {
        $evento->delete();
        return response()->json(['message' => 'Eliminado']);
    }
}
