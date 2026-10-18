<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Consulta;
use App\Models\Empresa;
use App\Models\Especie;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MorbilidadReporteController extends Controller
{
    public function exportPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->subMonths(3)->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $idEspecie = $request->input('id_especie');

        $query = Consulta::with([
            'mascota.cliente',
            'mascota.raza.especie',
            'veterinario.puesto',
        ])
        ->whereBetween('created_at', [
            Carbon::parse($fechaInicio)->startOfDay(),
            Carbon::parse($fechaFin)->endOfDay(),
        ]);

        if (!empty($idEspecie)) {
            $query->whereHas('mascota.raza', function ($q) use ($idEspecie) {
                $q->where('id_especie', $idEspecie);
            });
        }

        $consultas = $query->orderBy('created_at', 'desc')->get();

        $totalConsultas = $consultas->count();
        $pacientesUnicos = $consultas->pluck('id_mascota')->unique()->count();

        // 1. Ranking de Diagnósticos Definitivos
        $diagnosticosDefinitivos = $consultas
            ->filter(fn ($c) => !empty(trim($c->diagnostico_definitivo ?? '')))
            ->groupBy(function ($c) {
                return Str::ucfirst(trim($c->diagnostico_definitivo));
            })
            ->map(function ($items, $diag) use ($totalConsultas) {
                $count = $items->count();
                return [
                    'diagnostico' => $diag,
                    'casos' => $count,
                    'porcentaje' => $totalConsultas > 0 ? round(($count / $totalConsultas) * 100, 1) : 0,
                ];
            })
            ->sortByDesc('casos')
            ->values();

        // 2. Ranking de Diagnósticos Presuntivos Frecuentes
        $diagnosticosPresuntivos = $consultas
            ->filter(fn ($c) => !empty(trim($c->diagnostico_presuntivo ?? '')))
            ->groupBy(function ($c) {
                return Str::ucfirst(trim($c->diagnostico_presuntivo));
            })
            ->map(function ($items, $diag) use ($totalConsultas) {
                $count = $items->count();
                return [
                    'diagnostico' => $diag,
                    'casos' => $count,
                    'porcentaje' => $totalConsultas > 0 ? round(($count / $totalConsultas) * 100, 1) : 0,
                ];
            })
            ->sortByDesc('casos')
            ->values();

        // 3. Distribución por Especie
        $distribucionEspecies = $consultas->groupBy(function ($c) {
            return $c->mascota?->raza?->especie?->nombre ?? 'No especificada';
        })->map(function ($items, $especie) use ($totalConsultas) {
            $count = $items->count();
            return [
                'especie' => $especie,
                'total' => $count,
                'porcentaje' => $totalConsultas > 0 ? round(($count / $totalConsultas) * 100, 1) : 0,
            ];
        })->sortByDesc('total');

        // 4. Distribución por Sexo
        $distribucionSexo = $consultas->groupBy(function ($c) {
            $sexo = $c->mascota?->sexo;
            return match ($sexo) {
                'M' => 'Machos',
                'H' => 'Hembras',
                default => 'No especificado'
            };
        })->map(function ($items, $sexo) use ($totalConsultas) {
            $count = $items->count();
            return [
                'sexo' => $sexo,
                'total' => $count,
                'porcentaje' => $totalConsultas > 0 ? round(($count / $totalConsultas) * 100, 1) : 0,
            ];
        });

        // 5. Constantes Promedio
        $consultasConPeso = $consultas->where('peso', '>', 0);
        $pesoPromedio = $consultasConPeso->count() > 0 ? round($consultasConPeso->avg('peso'), 2) : 0;

        $consultasConTemp = $consultas->where('temperatura', '>', 0);
        $temperaturaPromedio = $consultasConTemp->count() > 0 ? round($consultasConTemp->avg('temperatura'), 1) : 0;

        $especieFiltro = !empty($idEspecie) ? Especie::find($idEspecie) : null;

        $pdf = Pdf::loadView('pdf.reportes.morbilidad', compact(
            'empresa',
            'consultas',
            'fechaInicio',
            'fechaFin',
            'idEspecie',
            'especieFiltro',
            'totalConsultas',
            'pacientesUnicos',
            'diagnosticosDefinitivos',
            'diagnosticosPresuntivos',
            'distribucionEspecies',
            'distribucionSexo',
            'pesoPromedio',
            'temperaturaPromedio'
        ))->setPaper('letter', 'portrait');

        $filename = 'reporte_morbilidad_' . Carbon::parse($fechaInicio)->format('Ymd') . '_' . Carbon::parse($fechaFin)->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }
}
