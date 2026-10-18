<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Cirugia;
use App\Models\Empleado;
use App\Models\Empresa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CirugiaReporteController extends Controller
{
    /**
     * Reporte Gerencial y Clínico de Quirófano por Período (Landscape)
     */
    public function exportPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->subMonths(3)->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $idEmpleado = $request->input('id_empleado');
        $estado = $request->input('estado');

        $query = Cirugia::with([
            'mascota.cliente',
            'mascota.raza.especie',
            'cirujano.puesto',
        ])
        ->whereBetween('fecha_cirugia', [
            Carbon::parse($fechaInicio)->startOfDay(),
            Carbon::parse($fechaFin)->endOfDay(),
        ]);

        if (!empty($idEmpleado)) {
            $query->where('id_empleado', $idEmpleado);
        }

        if (!empty($estado)) {
            $query->where('estado', $estado);
        }

        $cirugias = $query->orderBy('fecha_cirugia', 'asc')->get();

        // KPIs Quirúrgicos
        $totalCirugias = $cirugias->count();
        $finalizadas = $cirugias->filter(fn ($c) => strtolower($c->estado) === 'finalizada')->count();
        $enProceso = $cirugias->filter(fn ($c) => strtolower($c->estado) === 'en_proceso')->count();
        $programadas = $cirugias->filter(fn ($c) => strtolower($c->estado) === 'programada')->count();
        $canceladas = $cirugias->filter(fn ($c) => strtolower($c->estado) === 'cancelada')->count();

        $tasaExito = $totalCirugias > 0 ? round(($finalizadas / $totalCirugias) * 100, 1) : 0;
        $totalCosto = $cirugias->sum('costo');

        $cirugiasConTiempo = $cirugias->where('duracion_minutos', '>', 0);
        $tiempoTotalMinutos = $cirugiasConTiempo->sum('duracion_minutos');
        $duracionPromedio = $cirugiasConTiempo->count() > 0 ? round($cirugiasConTiempo->avg('duracion_minutos'), 0) : 0;

        // Resumen por Cirujano
        $resumenCirujanos = $cirugias->groupBy('id_empleado')->map(function ($items) {
            $cirujano = $items->first()->cirujano;
            $itemsConTiempo = $items->where('duracion_minutos', '>', 0);
            return [
                'nombre' => $cirujano ? $cirujano->nombre_completo : 'Sin Asignar',
                'puesto' => $cirujano?->puesto?->nombre ?? 'Cirujano',
                'total' => $items->count(),
                'finalizadas' => $items->filter(fn ($c) => strtolower($c->estado) === 'finalizada')->count(),
                'duracion_promedio' => $itemsConTiempo->count() > 0 ? round($itemsConTiempo->avg('duracion_minutos'), 0) : 0,
                'total_costo' => $items->sum('costo'),
            ];
        })->sortByDesc('total');

        $cirujanoFiltro = !empty($idEmpleado) ? Empleado::find($idEmpleado) : null;

        $pdf = Pdf::loadView('pdf.reportes.cirugias_periodo', compact(
            'empresa',
            'cirugias',
            'fechaInicio',
            'fechaFin',
            'idEmpleado',
            'estado',
            'cirujanoFiltro',
            'totalCirugias',
            'finalizadas',
            'enProceso',
            'programadas',
            'canceladas',
            'tasaExito',
            'totalCosto',
            'tiempoTotalMinutos',
            'duracionPromedio',
            'resumenCirujanos'
        ))->setPaper('letter', 'landscape');

        $filename = 'reporte_quirofano_' . Carbon::parse($fechaInicio)->format('Ymd') . '_' . Carbon::parse($fechaFin)->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }

    /**
     * Informe Estadístico de Actividad Quirúrgica y Complicaciones (Portrait)
     */
    public function estadisticasPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->subMonths(6)->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());

        $cirugias = Cirugia::with([
            'mascota.raza.especie',
            'cirujano.puesto',
        ])
        ->whereBetween('fecha_cirugia', [
            Carbon::parse($fechaInicio)->startOfDay(),
            Carbon::parse($fechaFin)->endOfDay(),
        ])
        ->orderBy('fecha_cirugia', 'desc')
        ->get();

        $totalCirugias = $cirugias->count();

        // 1. Ranking de Procedimientos Quirúrgicos
        $rankingProcedimientos = $cirugias
            ->filter(fn ($c) => !empty(trim($c->tipo_cirugia ?? '')))
            ->groupBy(fn ($c) => Str::ucfirst(trim($c->tipo_cirugia)))
            ->map(function ($items, $tipo) use ($totalCirugias) {
                $count = $items->count();
                return [
                    'tipo' => $tipo,
                    'total' => $count,
                    'porcentaje' => $totalCirugias > 0 ? round(($count / $totalCirugias) * 100, 1) : 0,
                    'costo_promedio' => round($items->avg('costo') ?? 0, 2),
                    'duracion_promedio' => round($items->avg('duracion_minutos') ?? 0, 0),
                ];
            })
            ->sortByDesc('total')
            ->values();

        // 2. Complicaciones Quirúrgicas
        $cirugiasConComplicaciones = $cirugias->filter(function ($c) {
            $comp = strtolower(trim($c->complicaciones ?? ''));
            return !empty($comp) && !str_contains($comp, 'ningun') && !str_contains($comp, 'sin complicacion');
        });

        $totalComplicaciones = $cirugiasConComplicaciones->count();
        $tasaComplicaciones = $totalCirugias > 0 ? round(($totalComplicaciones / $totalCirugias) * 100, 1) : 0;

        // 3. Tipos de Anestesia Empleada
        $distribucionAnestesia = $cirugias->groupBy(function ($c) {
            return !empty(trim($c->anestesia_utilizada ?? '')) ? Str::ucfirst(trim($c->anestesia_utilizada)) : 'No especificada';
        })->map(function ($items, $anestesia) use ($totalCirugias) {
            $count = $items->count();
            return [
                'anestesia' => $anestesia,
                'total' => $count,
                'porcentaje' => $totalCirugias > 0 ? round(($count / $totalCirugias) * 100, 1) : 0,
            ];
        })->sortByDesc('total');

        // 4. Distribución por Especie
        $distribucionEspecies = $cirugias->groupBy(function ($c) {
            return $c->mascota?->raza?->especie?->nombre ?? 'No especificada';
        })->map(function ($items, $especie) use ($totalCirugias) {
            $count = $items->count();
            return [
                'especie' => $especie,
                'total' => $count,
                'porcentaje' => $totalCirugias > 0 ? round(($count / $totalCirugias) * 100, 1) : 0,
            ];
        })->sortByDesc('total');

        // 5. Consentimientos
        $consentimientosFirmados = $cirugias->where('consentimiento_firmado', true)->count();
        $tasaConsentimiento = $totalCirugias > 0 ? round(($consentimientosFirmados / $totalCirugias) * 100, 1) : 0;

        $pdf = Pdf::loadView('pdf.reportes.cirugias_estadisticas', compact(
            'empresa',
            'fechaInicio',
            'fechaFin',
            'totalCirugias',
            'totalComplicaciones',
            'tasaComplicaciones',
            'rankingProcedimientos',
            'distribucionAnestesia',
            'distribucionEspecies',
            'consentimientosFirmados',
            'tasaConsentimiento',
            'cirugiasConComplicaciones'
        ))->setPaper('letter', 'portrait');

        $filename = 'estadisticas_quirofano_' . Carbon::parse($fechaInicio)->format('Ymd') . '_' . Carbon::parse($fechaFin)->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }
}
