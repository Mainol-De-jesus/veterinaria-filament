<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Mascota;
use Barryvdh\DomPDF\Facade\Pdf;

class MascotaPdfController extends Controller
{
    /**
     * Generar Carnet de Vacunación en PDF
     */
    public function carnetVacunas(Mascota $mascota)
    {
        $mascota->load([
            'cliente',
            'raza.especie',
            'vacunaciones.vacuna',
        ]);

        $vacunaciones = $mascota->vacunaciones()
            ->with(['vacuna', 'consulta.veterinario'])
            ->orderBy('fecha_aplicacion', 'desc')
            ->get();

        $empresa = Empresa::current();

        $pdf = Pdf::loadView('pdf.carnet_vacunas', compact('mascota', 'vacunaciones', 'empresa'))
            ->setPaper('letter');

        return $pdf->stream("carnet_vacunacion_{$mascota->nombre}.pdf");
    }

    /**
     * Generar Ficha Clínica Integral en PDF
     */
    public function fichaClinica(Mascota $mascota)
    {
        $mascota->load([
            'cliente',
            'raza.especie',
            'consultas' => fn ($q) => $q->with(['veterinario.puesto', 'recetas.producto'])->orderBy('created_at', 'desc'),
            'vacunaciones' => fn ($q) => $q->with(['vacuna', 'consulta.veterinario'])->orderBy('fecha_aplicacion', 'desc'),
            'cirugias' => fn ($q) => $q->with(['cirujano.puesto'])->orderBy('fecha_cirugia', 'desc'),
            'hospitalizaciones' => fn ($q) => $q->with(['veterinario.puesto'])->orderBy('fecha_ingreso', 'desc'),
        ]);

        $empresa = Empresa::current();

        $totalConsultas = $mascota->consultas->count();
        $totalCirugias = $mascota->cirugias->count();
        $totalHospitalizaciones = $mascota->hospitalizaciones->count();
        $totalVacunaciones = $mascota->vacunaciones->count();

        $edadFormateada = 'No registrada';
        if ($mascota->fecha_nacimiento) {
            $nacimiento = \Carbon\Carbon::parse($mascota->fecha_nacimiento);
            $anios = (int) $nacimiento->diffInYears(now());
            $meses = (int) $nacimiento->copy()->addYears($anios)->diffInMonths(now());
            if ($anios > 0) {
                $edadFormateada = "{$anios} " . ($anios == 1 ? 'año' : 'años') . ($meses > 0 ? " y {$meses} " . ($meses == 1 ? 'mes' : 'meses') : '');
            } else {
                $edadFormateada = "{$meses} " . ($meses == 1 ? 'mes' : 'meses');
            }
        }

        $pdf = Pdf::loadView('pdf.ficha_clinica', compact(
            'mascota',
            'empresa',
            'totalConsultas',
            'totalCirugias',
            'totalHospitalizaciones',
            'totalVacunaciones',
            'edadFormateada'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("ficha_clinica_{$mascota->nombre}.pdf");
    }
}
