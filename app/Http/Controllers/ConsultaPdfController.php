<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;
use Barryvdh\DomPDF\Facade\Pdf;

class ConsultaPdfController extends Controller
{
     public function show(Consulta $consulta)
    {
        $consulta->load([
            'mascota',
            'veterinario',
            'recetas',
            'evoluciones',
            'archivos',
        ]);

        $pdf = Pdf::loadView('pdf.consulta', compact('consulta'))
            ->setPaper('A4');

        return $pdf->stream("consulta_{$consulta->id_consulta}.pdf");
    }
}
