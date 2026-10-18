<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Empleado;
use App\Models\Empresa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CitasReporteController extends Controller
{
    public function exportPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $idEmpleado = $request->input('id_empleado');
        $estado = $request->input('estado');

        $query = Cita::with([
            'mascota.cliente',
            'mascota.raza.especie',
            'empleado.puesto',
        ])
        ->whereBetween('fecha_hora', [
            Carbon::parse($fechaInicio)->startOfDay(),
            Carbon::parse($fechaFin)->endOfDay(),
        ]);

        if (!empty($idEmpleado)) {
            $query->where('id_empleado', $idEmpleado);
        }

        if (!empty($estado)) {
            $query->where('estado', $estado);
        }

        $citas = $query->orderBy('fecha_hora', 'asc')->get();

        // Métricas e Indicadores Clave (KPIs)
        $totalCitas = $citas->count();
        $atendidas = $citas->filter(fn ($c) => strtolower($c->estado) === 'atendida')->count();
        $confirmadas = $citas->filter(fn ($c) => strtolower($c->estado) === 'confirmada')->count();
        $pendientes = $citas->filter(fn ($c) => strtolower($c->estado) === 'pendiente')->count();
        $canceladas = $citas->filter(fn ($c) => strtolower($c->estado) === 'cancelada')->count();

        $tasaCumplimiento = $totalCitas > 0 ? round(($atendidas / $totalCitas) * 100, 1) : 0;
        $tasaCancelacion = $totalCitas > 0 ? round(($canceladas / $totalCitas) * 100, 1) : 0;

        // Desglose por Veterinario
        $resumenVeterinarios = $citas->groupBy('id_empleado')->map(function ($items) {
            $vet = $items->first()->empleado;
            return [
                'nombre' => $vet ? $vet->nombre_completo : 'Sin Asignar',
                'puesto' => $vet?->puesto?->nombre ?? 'Médico Veterinario',
                'total' => $items->count(),
                'atendidas' => $items->filter(fn ($c) => strtolower($c->estado) === 'atendida')->count(),
                'pendientes' => $items->filter(fn ($c) => in_array(strtolower($c->estado), ['pendiente', 'confirmada']))->count(),
                'canceladas' => $items->filter(fn ($c) => strtolower($c->estado) === 'cancelada')->count(),
            ];
        })->sortByDesc('total');

        // Veterinario filtrado (si aplica)
        $veterinarioFiltro = !empty($idEmpleado) ? Empleado::find($idEmpleado) : null;

        $pdf = Pdf::loadView('pdf.reportes.citas_periodo', compact(
            'empresa',
            'citas',
            'fechaInicio',
            'fechaFin',
            'idEmpleado',
            'estado',
            'veterinarioFiltro',
            'totalCitas',
            'atendidas',
            'confirmadas',
            'pendientes',
            'canceladas',
            'tasaCumplimiento',
            'tasaCancelacion',
            'resumenVeterinarios'
        ))->setPaper('letter', 'landscape');

        $filename = 'reporte_citas_' . Carbon::parse($fechaInicio)->format('Ymd') . '_' . Carbon::parse($fechaFin)->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }
}
