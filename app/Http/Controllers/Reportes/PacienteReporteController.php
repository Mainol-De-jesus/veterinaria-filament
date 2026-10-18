<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\Especie;
use App\Models\Mascota;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PacienteReporteController extends Controller
{
    /**
     * Generar Censo y Padrón Poblacional de Pacientes en PDF (Landscape)
     */
    public function exportPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $idEspecie = $request->input('id_especie');
        $sexoFiltro = $request->input('sexo');

        $query = Mascota::with(['cliente', 'raza.especie']);

        if (!empty($fechaInicio)) {
            $query->where('created_at', '>=', Carbon::parse($fechaInicio)->startOfDay());
        }

        if (!empty($fechaFin)) {
            $query->where('created_at', '<=', Carbon::parse($fechaFin)->endOfDay());
        }

        if (!empty($idEspecie)) {
            $query->whereHas('raza', function ($q) use ($idEspecie) {
                $q->where('id_especie', $idEspecie);
            });
        }

        if (!empty($sexoFiltro)) {
            $query->where('sexo', $sexoFiltro);
        }

        $mascotas = $query->orderBy('created_at', 'desc')->get();

        $totalPacientes = $mascotas->count();
        $totalPropietarios = $mascotas->pluck('id_cliente')->filter()->unique()->count();

        // 1. Desglose por Especie
        $distribucionEspecies = $mascotas->groupBy(function ($m) {
            return $m->raza?->especie?->nombre ?? 'No especificada';
        })->map(function ($items, $especie) use ($totalPacientes) {
            $count = $items->count();
            return [
                'especie' => $especie,
                'total' => $count,
                'porcentaje' => $totalPacientes > 0 ? round(($count / $totalPacientes) * 100, 1) : 0,
            ];
        })->sortByDesc('total')->values();

        // 2. Distribución por Sexo
        $machosCount = $mascotas->where('sexo', 'M')->count();
        $hembrasCount = $mascotas->where('sexo', 'H')->count();
        $otrosSexoCount = $totalPacientes - ($machosCount + $hembrasCount);

        $distribucionSexo = [
            'machos' => [
                'total' => $machosCount,
                'porcentaje' => $totalPacientes > 0 ? round(($machosCount / $totalPacientes) * 100, 1) : 0,
            ],
            'hembras' => [
                'total' => $hembrasCount,
                'porcentaje' => $totalPacientes > 0 ? round(($hembrasCount / $totalPacientes) * 100, 1) : 0,
            ],
            'otros' => [
                'total' => $otrosSexoCount,
                'porcentaje' => $totalPacientes > 0 ? round(($otrosSexoCount / $totalPacientes) * 100, 1) : 0,
            ],
        ];

        // 3. Peso Promedio
        $mascotasConPeso = $mascotas->where('peso', '>', 0);
        $pesoPromedio = $mascotasConPeso->count() > 0 ? round($mascotasConPeso->avg('peso'), 2) : 0;

        // 4. Especie seleccionada para el título o etiquetas
        $especieSeleccionada = !empty($idEspecie) ? Especie::find($idEspecie) : null;

        $pdf = Pdf::loadView('pdf.reportes.pacientes_censo', compact(
            'empresa',
            'mascotas',
            'fechaInicio',
            'fechaFin',
            'idEspecie',
            'especieSeleccionada',
            'sexoFiltro',
            'totalPacientes',
            'totalPropietarios',
            'distribucionEspecies',
            'distribucionSexo',
            'pesoPromedio'
        ))->setPaper('letter', 'landscape');

        $timestamp = now()->format('Ymd_His');
        return $pdf->stream("censo_poblacional_pacientes_{$timestamp}.pdf");
    }
}
