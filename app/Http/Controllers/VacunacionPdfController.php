<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Vacunacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class VacunacionPdfController extends Controller
{
    /**
     * Certificado Oficial de Vacunación e Inmunización Individual (PDF)
     */
    public function certificado(Vacunacion $vacunacion)
    {
        $empresa = Empresa::current();

        $vacunacion->load([
            'mascota.cliente',
            'mascota.raza.especie',
            'vacuna.especie',
            'consulta.veterinario.puesto',
        ]);

        $pdf = Pdf::loadView('pdf.vacunaciones.certificado_vacuna', compact(
            'vacunacion',
            'empresa'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("certificado_vacunacion_{$vacunacion->id_vacunacion}.pdf");
    }
}
