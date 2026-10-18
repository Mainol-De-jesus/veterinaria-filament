<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\Hospitalizacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HospitalizacionReporteController extends Controller
{
    /**
     * Censo General y Ocupación Hospitalaria por Período (Landscape)
     */
    public function exportPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->subMonths(3)->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $sala = $request->input('sala');
        $estado = $request->input('estado');

        $query = Hospitalizacion::with([
            'mascota.cliente',
            'mascota.raza.especie',
            'veterinario.puesto',
            'cliente',
        ])
        ->whereBetween('fecha_ingreso', [
            Carbon::parse($fechaInicio)->startOfDay(),
            Carbon::parse($fechaFin)->endOfDay(),
        ]);

        if (!empty($sala)) {
            $query->where('sala', $sala);
        }

        if (!empty($estado)) {
            $query->where('estado', $estado);
        }

        $hospitalizaciones = $query->orderBy('fecha_ingreso', 'asc')->get();

        // Cálculo de estancia para cada registro
        $hospitalizaciones->each(function ($h) {
            $inicio = Carbon::parse($h->fecha_ingreso);
            $fin = $h->fecha_alta ? Carbon::parse($h->fecha_alta) : now();
            $h->dias_calculados = max(1, $inicio->diffInDays($fin));
        });

        // KPIs Hospitalarios
        $totalHospitalizaciones = $hospitalizaciones->count();
        $activas = $hospitalizaciones->filter(fn ($h) => strtolower($h->estado) === 'activa')->count();
        $altas = $hospitalizaciones->filter(fn ($h) => strtolower($h->estado) === 'alta')->count();
        $fallecidos = $hospitalizaciones->filter(fn ($h) => strtolower($h->estado) === 'fallecido')->count();
        $canceladas = $hospitalizaciones->filter(fn ($h) => strtolower($h->estado) === 'cancelada')->count();

        $diasTotales = $hospitalizaciones->sum('dias_calculados');
        $promedioDias = $totalHospitalizaciones > 0 ? round($diasTotales / $totalHospitalizaciones, 1) : 0;
        $totalFacturado = $hospitalizaciones->sum(fn ($h) => $h->costo_final ?? $h->costo_estimado ?? 0);

        // Desglose por Sala
        $resumenSalas = $hospitalizaciones->groupBy(function ($h) {
            return !empty(trim($h->sala ?? '')) ? $h->sala : 'General';
        })->map(function ($items, $nombreSala) {
            $total = $items->count();
            $dias = $items->sum('dias_calculados');
            return [
                'sala' => $nombreSala,
                'total' => $total,
                'activas' => $items->filter(fn ($h) => strtolower($h->estado) === 'activa')->count(),
                'altas' => $items->filter(fn ($h) => strtolower($h->estado) === 'alta')->count(),
                'promedio_dias' => $total > 0 ? round($dias / $total, 1) : 0,
                'costo_total' => $items->sum(fn ($h) => $h->costo_final ?? $h->costo_estimado ?? 0),
            ];
        })->sortByDesc('total');

        $pdf = Pdf::loadView('pdf.reportes.hospitalizaciones_periodo', compact(
            'empresa',
            'hospitalizaciones',
            'fechaInicio',
            'fechaFin',
            'sala',
            'estado',
            'totalHospitalizaciones',
            'activas',
            'altas',
            'fallecidos',
            'canceladas',
            'diasTotales',
            'promedioDias',
            'totalFacturado',
            'resumenSalas'
        ))->setPaper('letter', 'landscape');

        $filename = 'censo_hospitalizacion_' . Carbon::parse($fechaInicio)->format('Ymd') . '_' . Carbon::parse($fechaFin)->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }

    /**
     * Informe Estadístico y Morbilidad Hospitalaria (Portrait)
     */
    public function estadisticasPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->subMonths(6)->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());

        $hospitalizaciones = Hospitalizacion::with([
            'mascota.raza.especie',
            'veterinario.puesto',
        ])
        ->whereBetween('fecha_ingreso', [
            Carbon::parse($fechaInicio)->startOfDay(),
            Carbon::parse($fechaFin)->endOfDay(),
        ])
        ->get();

        $hospitalizaciones->each(function ($h) {
            $inicio = Carbon::parse($h->fecha_ingreso);
            $fin = $h->fecha_alta ? Carbon::parse($h->fecha_alta) : now();
            $h->dias_calculados = max(1, $inicio->diffInDays($fin));
        });

        $totalPacientes = $hospitalizaciones->count();

        // 1. Distribución por Tipo de Hospitalización
        $distribucionTipo = $hospitalizaciones->groupBy(function ($h) {
            return match ($h->tipo) {
                'cuidados_intensivos' => 'Cuidados Intensivos (UCI)',
                'postquirurgica'      => 'Postquirúrgica',
                default               => 'Observación General'
            };
        })->map(function ($items, $tipo) use ($totalPacientes) {
            $count = $items->count();
            return [
                'tipo' => $tipo,
                'total' => $count,
                'porcentaje' => $totalPacientes > 0 ? round(($count / $totalPacientes) * 100, 1) : 0,
                'promedio_dias' => $count > 0 ? round($items->avg('dias_calculados'), 1) : 0,
            ];
        })->sortByDesc('total');

        // 2. Ranking de Diagnósticos Hospitalarios
        $rankingDiagnosticos = $hospitalizaciones
            ->filter(fn ($h) => !empty(trim($h->diagnostico ?? '')))
            ->groupBy(fn ($h) => Str::ucfirst(trim($h->diagnostico)))
            ->map(function ($items, $diag) use ($totalPacientes) {
                $count = $items->count();
                return [
                    'diagnostico' => $diag,
                    'casos' => $count,
                    'porcentaje' => $totalPacientes > 0 ? round(($count / $totalPacientes) * 100, 1) : 0,
                ];
            })
            ->sortByDesc('casos')
            ->values();

        // 3. Distribución por Especie
        $distribucionEspecies = $hospitalizaciones->groupBy(function ($h) {
            return $h->mascota?->raza?->especie?->nombre ?? 'No especificada';
        })->map(function ($items, $esp) use ($totalPacientes) {
            $count = $items->count();
            return [
                'especie' => $esp,
                'total' => $count,
                'porcentaje' => $totalPacientes > 0 ? round(($count / $totalPacientes) * 100, 1) : 0,
            ];
        })->sortByDesc('total');

        // 4. Promedios Fisiológicos al Ingreso
        $hospConPeso = $hospitalizaciones->where('peso_ingreso', '>', 0);
        $pesoPromedio = $hospConPeso->count() > 0 ? round($hospConPeso->avg('peso_ingreso'), 2) : 0;

        $hospConTemp = $hospitalizaciones->where('temperatura_ingreso', '>', 0);
        $tempPromedio = $hospConTemp->count() > 0 ? round($hospConTemp->avg('temperatura_ingreso'), 1) : 0;

        // 5. Estancias Prolongadas (> 3 días)
        $estanciasProlongadas = $hospitalizaciones->where('dias_calculados', '>', 3)->count();
        $tasaProlongadas = $totalPacientes > 0 ? round(($estanciasProlongadas / $totalPacientes) * 100, 1) : 0;

        $pdf = Pdf::loadView('pdf.reportes.hospitalizaciones_estadisticas', compact(
            'empresa',
            'fechaInicio',
            'fechaFin',
            'totalPacientes',
            'distribucionTipo',
            'rankingDiagnosticos',
            'distribucionEspecies',
            'pesoPromedio',
            'tempPromedio',
            'estanciasProlongadas',
            'tasaProlongadas'
        ))->setPaper('letter', 'portrait');

        $filename = 'estadisticas_hospitalarias_' . Carbon::parse($fechaInicio)->format('Ymd') . '_' . Carbon::parse($fechaFin)->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }
}
