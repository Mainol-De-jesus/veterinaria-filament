<?php

namespace App\Http\Controllers;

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
            ->with('vacuna')
            ->orderBy('fecha_aplicacion', 'desc')
            ->get();

        $pdf = Pdf::loadView('pdf.carnet_vacunas', compact('mascota', 'vacunaciones'))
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
            'consultas.veterinario',
            'consultas.recetas',
            'vacunaciones.vacuna',
            'cirugias.cirujano',
            'hospitalizaciones.veterinario',
        ]);

        $pdf = Pdf::loadView('pdf.ficha_clinica', compact('mascota'))
            ->setPaper('letter');

        return $pdf->stream("ficha_clinica_{$mascota->nombre}.pdf");
    }
}
