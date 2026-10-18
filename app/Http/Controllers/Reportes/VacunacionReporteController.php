<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\Vacuna;
use App\Models\Vacunacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class VacunacionReporteController extends Controller
{
    /**
     * Reporte de Control y Agenda de Vacunaciones por Período (Landscape)
     */
    public function exportPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->subMonths(2)->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $idVacuna = $request->input('id_vacuna');
        $estadoVacuna = $request->input('estado_vacuna');
        $idEspecie = $request->input('id_especie');

        $query = Vacunacion::with([
            'mascota.cliente',
            'mascota.raza.especie',
            'vacuna.especie',
            'consulta.veterinario.puesto',
        ])
        ->whereBetween('fecha_aplicacion', [
            Carbon::parse($fechaInicio)->toDateString(),
            Carbon::parse($fechaFin)->toDateString(),
        ]);

        if (!empty($idVacuna)) {
            $query->where('id_vacuna', $idVacuna);
        }

        if (!empty($estadoVacuna)) {
            $query->where('estado_vacuna', $estadoVacuna);
        }

        if (!empty($idEspecie)) {
            $query->whereHas('mascota.raza', function ($q) use ($idEspecie) {
                $q->where('id_especie', $idEspecie);
            });
        }

        $vacunaciones = $query->orderBy('fecha_aplicacion', 'asc')
            ->orderBy('hora_aplicacion', 'asc')
            ->get();

        // Métricas e Indicadores Clave (KPIs)
        $totalInmunizaciones = $vacunaciones->count();
        $confirmadas = $vacunaciones->filter(function ($v) {
            return $v->confirmado || in_array(strtolower($v->estado_vacuna ?? ''), ['confirmada', 'aplicada']);
        })->count();

        $pendientes = $vacunaciones->filter(function ($v) {
            return strtolower($v->estado_vacuna ?? '') === 'pendiente' && !$v->confirmado;
        })->count();

        $reagendadas = $vacunaciones->filter(function ($v) {
            return strtolower($v->estado_vacuna ?? '') === 'reagendada';
        })->count();

        $vencidas = $vacunaciones->filter(function ($v) {
            return $v->proxima_fecha && $v->proxima_fecha < now() && !$v->confirmado;
        })->count();

        $tasaCumplimiento = $totalInmunizaciones > 0
            ? round(($confirmadas / $totalInmunizaciones) * 100, 1)
            : 0;

        // Distribución por Tipo de Vacuna
        $porTipoVacuna = $vacunaciones->groupBy(function ($v) {
            return $v->vacuna?->nombre ?? 'Otras Inmunizaciones';
        })->map(function ($items, $nombre) use ($totalInmunizaciones) {
            $cnt = $items->count();
            return [
                'nombre' => $nombre,
                'total' => $cnt,
                'porcentaje' => $totalInmunizaciones > 0 ? round(($cnt / $totalInmunizaciones) * 100, 1) : 0,
            ];
        })->sortByDesc('total');

        $filtroVacunaNombre = $idVacuna ? Vacuna::find($idVacuna)?->nombre : null;

        $pdf = Pdf::loadView('pdf.reportes.vacunaciones_periodo', compact(
            'empresa',
            'vacunaciones',
            'fechaInicio',
            'fechaFin',
            'idVacuna',
            'filtroVacunaNombre',
            'estadoVacuna',
            'totalInmunizaciones',
            'confirmadas',
            'pendientes',
            'reagendadas',
            'vencidas',
            'tasaCumplimiento',
            'porTipoVacuna'
        ))->setPaper('letter', 'landscape');

        return $pdf->stream("reporte_vacunaciones_{$fechaInicio}_{$fechaFin}.pdf");
    }

    /**
     * Reporte de Refuerzos Pendientes y Pacientes en Riesgo Inmunológico (Portrait)
     */
    public function refuerzosPendientesPdf(Request $request)
    {
        $empresa = Empresa::current();

        $diasAnticipacion = (int) $request->input('dias_anticipacion', 30);
        $idVacuna = $request->input('id_vacuna');

        $fechaLimite = now()->addDays($diasAnticipacion)->endOfDay();

        $query = Vacunacion::with([
            'mascota.cliente',
            'mascota.raza.especie',
            'vacuna.especie',
        ])
        ->whereNotNull('proxima_fecha')
        ->where('confirmado', false)
        ->where('proxima_fecha', '<=', $fechaLimite);

        if (!empty($idVacuna)) {
            $query->where('id_vacuna', $idVacuna);
        }

        $pendientes = $query->orderBy('proxima_fecha', 'asc')->get();

        // Categorización por urgencia de llamada / recall
        $vencidasCriticas = $pendientes->filter(fn ($v) => $v->proxima_fecha < now());
        $proximos7Dias = $pendientes->filter(fn ($v) => $v->proxima_fecha >= now() && $v->proxima_fecha <= now()->addDays(7));
        $proximos30Dias = $pendientes->filter(fn ($v) => $v->proxima_fecha > now()->addDays(7));

        $totalEnRiesgo = $pendientes->count();
        $totalVencidas = $vencidasCriticas->count();
        $totalProximos7 = $proximos7Dias->count();
        $totalProximos30 = $proximos30Dias->count();

        $filtroVacunaNombre = $idVacuna ? Vacuna::find($idVacuna)?->nombre : null;

        $pdf = Pdf::loadView('pdf.reportes.vacunaciones_pendientes', compact(
            'empresa',
            'pendientes',
            'diasAnticipacion',
            'filtroVacunaNombre',
            'totalEnRiesgo',
            'totalVencidas',
            'totalProximos7',
            'totalProximos30'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("reporte_refuerzos_pendientes_" . now()->format('Ymd') . ".pdf");
    }
}
