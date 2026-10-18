<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Empleado;
use App\Models\Empresa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProductividadReporteController extends Controller
{
    public function exportPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->subMonths(3)->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $idEmpleado = $request->input('id_empleado');

        $start = Carbon::parse($fechaInicio)->startOfDay();
        $end = Carbon::parse($fechaFin)->endOfDay();
        $diasPeriodo = max(1, $start->diffInDays($end) + 1);

        // Consultas en el rango
        $consultasQuery = Consulta::with([
            'mascota.cliente',
            'mascota.raza.especie',
            'veterinario.puesto',
            'recetas',
        ])
        ->whereBetween('created_at', [$start, $end]);

        // Citas en el rango
        $citasQuery = Cita::whereBetween('fecha_hora', [$start, $end]);

        if (!empty($idEmpleado)) {
            $consultasQuery->where('id_empleado', $idEmpleado);
            $citasQuery->where('id_empleado', $idEmpleado);
        }

        $consultas = $consultasQuery->orderBy('created_at', 'desc')->get();
        $citas = $citasQuery->get();

        // KPIs Globales
        $totalConsultas = $consultas->count();
        $consultasCerradas = $consultas->where('estado', 'cerrada')->count();
        $consultasAbiertas = $consultas->where('estado', 'abierta')->count();
        $tasaResolucion = $totalConsultas > 0 ? round(($consultasCerradas / $totalConsultas) * 100, 1) : 0;

        $totalRecetas = $consultas->sum(fn ($c) => $c->recetas->count());
        $totalCitas = $citas->count();
        $citasAtendidas = $citas->filter(fn ($c) => strtolower($c->estado) === 'atendida')->count();
        $tasaCumplimientoCitas = $totalCitas > 0 ? round(($citasAtendidas / $totalCitas) * 100, 1) : 0;

        // Desglose por Veterinario
        // Obtenemos los empleados que son veterinarios o que tienen consultas/citas
        $empleadosQuery = Empleado::with('puesto');
        if (!empty($idEmpleado)) {
            $empleadosQuery->where('id_empleado', $idEmpleado);
        }
        $empleados = $empleadosQuery->get();

        $resumenVeterinarios = $empleados->map(function ($emp) use ($consultas, $citas, $diasPeriodo) {
            $consultasEmp = $consultas->where('id_empleado', $emp->id_empleado);
            $citasEmp = $citas->where('id_empleado', $emp->id_empleado);

            $totalCons = $consultasEmp->count();
            $cerradas = $consultasEmp->where('estado', 'cerrada')->count();
            $recetas = $consultasEmp->sum(fn ($c) => $c->recetas->count());

            $citasTotal = $citasEmp->count();
            $citasCumplidas = $citasEmp->filter(fn ($c) => strtolower($c->estado) === 'atendida')->count();

            $promedioDiario = round($totalCons / $diasPeriodo, 2);
            $tasaEfectividad = $totalCons > 0 ? round(($cerradas / $totalCons) * 100, 1) : 0;
            $tasaCitas = $citasTotal > 0 ? round(($citasCumplidas / $citasTotal) * 100, 1) : 0;

            return [
                'id_empleado' => $emp->id_empleado,
                'nombre' => $emp->nombre_completo,
                'cedula' => $emp->cedula,
                'puesto' => $emp->puesto?->nombre ?? 'Médico Veterinario',
                'consultas' => $totalCons,
                'cerradas' => $cerradas,
                'abiertas' => $totalCons - $cerradas,
                'tasa_efectividad' => $tasaEfectividad,
                'recetas' => $recetas,
                'citas_total' => $citasTotal,
                'citas_cumplidas' => $citasCumplidas,
                'tasa_citas' => $tasaCitas,
                'promedio_diario' => $promedioDiario,
            ];
        })
        ->filter(fn ($v) => $v['consultas'] > 0 || $v['citas_total'] > 0 || !empty($idEmpleado))
        ->sortByDesc('consultas')
        ->values();

        $veterinarioFiltro = !empty($idEmpleado) ? Empleado::find($idEmpleado) : null;

        $pdf = Pdf::loadView('pdf.reportes.productividad', compact(
            'empresa',
            'fechaInicio',
            'fechaFin',
            'idEmpleado',
            'veterinarioFiltro',
            'diasPeriodo',
            'totalConsultas',
            'consultasCerradas',
            'consultasAbiertas',
            'tasaResolucion',
            'totalRecetas',
            'totalCitas',
            'citasAtendidas',
            'tasaCumplimientoCitas',
            'resumenVeterinarios',
            'consultas'
        ))->setPaper('letter', 'portrait');

        $filename = 'reporte_productividad_' . Carbon::parse($fechaInicio)->format('Ymd') . '_' . Carbon::parse($fechaFin)->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }
}
