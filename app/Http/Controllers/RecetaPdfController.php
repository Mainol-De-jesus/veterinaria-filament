<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Empresa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RecetaPdfController extends Controller
{
    /**
     * Receta Médica Veterinaria Oficial e Indicaciones Terapéuticas (PDF)
     */
    public function show(Consulta $consulta)
    {
        $empresa = Empresa::current();

        $consulta->load([
            'mascota.cliente',
            'mascota.raza.especie',
            'veterinario.puesto',
            'recetas.producto',
        ]);

        $pdf = Pdf::loadView('pdf.recetas.receta_medica', compact(
            'consulta',
            'empresa'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("receta_medica_{$consulta->id_consulta}.pdf");
    }
}
