<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Vacunacion;
use BackedEnum;
use Illuminate\Support\Facades\Auth;

class Calendario extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';

    protected string $view = 'filament.pages.calendario';

    protected static ?string $navigationLabel = 'Calendario veterinario';

    protected static ?string $title = 'Calendario de vacunaciones';

    public function getEventos(): array
{
    return Vacunacion::with(['mascota', 'vacuna'])
        ->whereNotNull('proxima_fecha')
        ->get()
        ->map(function ($vac) {

            $color = '#3b82f6'; // pendiente azul

            switch ($vac->estado_vacuna) {
                case 'confirmada':
                    $color = '#22c55e';
                    break;
                case 'vencida':
                    $color = '#dc2626';
                    break;
                case 'reagendada':
                    $color = '#f97316';
                    break;
                case 'cancelada':
                    $color = '#6b7280';
                    break;
            }

            $inicio = $vac->proxima_fecha;

            if ($vac->hora_aplicacion) {
                $inicio = $vac->proxima_fecha . ' ' . $vac->hora_aplicacion;
            }

            return [
                'id' => $vac->id_vacunacion,
                'title' => $vac->mascota->nombre . ' - ' . $vac->vacuna->nombre,
                'start' => $inicio,
                'end' => $vac->hora_aplicacion
                    ? \Carbon\Carbon::parse($inicio)
                        ->addMinutes($vac->duracion_minutos)
                        ->toDateTimeString()
                    : null,
                'url' => route('filament.admin.resources.vacunacions.view', $vac),
                'backgroundColor' => $color,
                'borderColor' => $color,
            ];
        })
        ->toArray();
}

public function reagendarEvento($id, $nuevaFecha)
{
    $vac = Vacunacion::find($id);

    if (!$vac) return;

    \App\Models\VacunacionHistorial::create([
        'id_vacunacion' => $vac->id_vacunacion,
        'fecha_anterior' => $vac->proxima_fecha,
        'fecha_nueva' => \Carbon\Carbon::parse($nuevaFecha)->toDateString(),
        'usuario_id' => Auth::id(),
    ]);

    $vac->update([
        'proxima_fecha' => \Carbon\Carbon::parse($nuevaFecha)->toDateString(),
        'hora_aplicacion' => \Carbon\Carbon::parse($nuevaFecha)->format('H:i:s'),
        'estado_vacuna' => 'reagendada'
    ]);
}

public function actualizarDuracionEvento($id, $inicio, $fin)
{
    $vac = Vacunacion::find($id);

    if (!$vac) return;

    $duracion = \Carbon\Carbon::parse($inicio)
        ->diffInMinutes(\Carbon\Carbon::parse($fin));

    $vac->update([
        'duracion_minutos' => $duracion
    ]);
}


}
