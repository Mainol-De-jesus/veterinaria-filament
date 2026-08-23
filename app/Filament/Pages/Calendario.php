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
        // 1. Recuperar Vacunaciones
        $vacunaciones = Vacunacion::with(['mascota', 'vacuna'])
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

                $inicio = $vac->proxima_fecha instanceof \Carbon\Carbon 
                    ? $vac->proxima_fecha->toDateString() 
                    : \Carbon\Carbon::parse($vac->proxima_fecha)->toDateString();

                if ($vac->hora_aplicacion) {
                    $inicio .= ' ' . $vac->hora_aplicacion;
                }

                return [
                    'id' => 'vac_' . $vac->id_vacunacion,
                    'title' => '💉 ' . ($vac->mascota->nombre ?? 'Mascota') . ' - ' . ($vac->vacuna->nombre ?? 'Refuerzo'),
                    'start' => $inicio,
                    'end' => $vac->hora_aplicacion
                        ? \Carbon\Carbon::parse($inicio)
                            ->addMinutes($vac->duracion_minutos ?? 15)
                            ->toDateTimeString()
                        : null,
                    'url' => route('filament.admin.resources.vacunacions.view', $vac),
                    'backgroundColor' => $color,
                    'borderColor' => $color,
                ];
            })
            ->toArray();

        // 2. Recuperar Citas Clínicas
        $citas = \App\Models\Cita::with(['mascota', 'empleado'])
            ->get()
            ->map(function ($cita) {
                $color = '#8b5cf6'; // Violeta por defecto

                switch (strtolower($cita->estado)) {
                    case 'confirmada':
                        $color = '#10b981';
                        break;
                    case 'cancelada':
                        $color = '#ef4444';
                        break;
                    case 'atendida':
                        $color = '#6b7280';
                        break;
                    case 'pendiente':
                        $color = '#a78bfa';
                        break;
                }

                $motivosText = [
                    'consulta_general'        => 'Consulta general',
                    'vacunacion'              => 'Vacunación',
                    'desparasitacion'         => 'Desparasitación',
                    'cirugia'                 => 'Cirugía',
                    'control_postoperatorio'  => 'Control postoperatorio',
                    'esterilizacion'          => 'Esterilización',
                    'emergencia'              => '🚨 Emergencia',
                    'analisis_laboratorio'    => 'Análisis de lab.',
                    'radiografia'             => 'Radiografía',
                    'ultrasonido'             => 'Ultrasonido',
                    'hospitalizacion'         => 'Hospitalización',
                    'control_prenatal'        => 'Control prenatal',
                    'tratamiento_cronico'     => 'Tratamiento crónico',
                    'limpieza_dental'         => 'Limpieza dental',
                    'control_peso'            => 'Control de peso',
                    'otro'                    => 'Otro',
                ];

                $motivoLabel = $motivosText[$cita->motivo] ?? ucfirst(str_replace('_', ' ', $cita->motivo));
                $inicio = $cita->fecha_hora instanceof \Carbon\Carbon 
                    ? $cita->fecha_hora->toDateTimeString() 
                    : \Carbon\Carbon::parse($cita->fecha_hora)->toDateTimeString();

                return [
                    'id' => 'cita_' . $cita->id_cita,
                    'title' => '📅 ' . ($cita->mascota->nombre ?? 'Mascota') . ' - ' . $motivoLabel,
                    'start' => $inicio,
                    'end' => \Carbon\Carbon::parse($inicio)->addMinutes(30)->toDateTimeString(), // 30 mins por defecto
                    'url' => route('filament.admin.resources.citas.view', $cita),
                    'backgroundColor' => $color,
                    'borderColor' => $color,
                ];
            })
            ->toArray();

        return array_merge($vacunaciones, $citas);
    }

    public function reagendarEvento($id, $nuevaFecha)
    {
        if (str_starts_with($id, 'vac_')) {
            $realId = substr($id, 4);
            $vac = Vacunacion::find($realId);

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
        } elseif (str_starts_with($id, 'cita_')) {
            $realId = substr($id, 5);
            $cita = \App\Models\Cita::find($realId);

            if (!$cita) return;

            $cita->update([
                'fecha_hora' => \Carbon\Carbon::parse($nuevaFecha)->toDateTimeString(),
                'estado' => 'Confirmada'
            ]);
        }
    }

    public function actualizarDuracionEvento($id, $inicio, $fin)
    {
        if (str_starts_with($id, 'vac_')) {
            $realId = substr($id, 4);
            $vac = Vacunacion::find($realId);

            if (!$vac) return;

            $duracion = \Carbon\Carbon::parse($inicio)
                ->diffInMinutes(\Carbon\Carbon::parse($fin));

            $vac->update([
                'duracion_minutos' => $duracion
            ]);
        }
    }


}
