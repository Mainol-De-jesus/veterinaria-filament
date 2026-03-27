<?php

namespace App\Http\Controllers;

use App\Models\EventoCalendario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventoCalendarioController extends Controller
{
    public function index(Request $request)
    {
        return EventoCalendario::with(['mascota','cliente'])
            ->whereMonth('fecha', $request->month)
            ->whereYear('fecha', $request->year)
            ->get();
    }

    public function store(Request $request)
    {
        $evento = EventoCalendario::create([
            ...$request->all(),
             'usuario_id' => Auth::id(),
        ]);

        return response()->json($evento, 201);
    }

    public function update(Request $request, EventoCalendario $evento)
    {
        $evento->update($request->all());
        return response()->json($evento);
    }

    public function destroy(EventoCalendario $evento)
    {
        $evento->delete();
        return response()->json(['message' => 'Eliminado']);
    }
}
