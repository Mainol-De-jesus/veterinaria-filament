<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;
use Barryvdh\DomPDF\Facade\Pdf;

class ConsultaPdfController extends Controller
{
    public function show(Consulta $consulta)
    {
        $empresa = \App\Models\Empresa::current();

        $consulta->load([
            'mascota.cliente',
            'mascota.raza.especie',
            'veterinario.puesto',
            'recetas.producto',
            'evoluciones',
            'archivos',
        ]);

        $pdf = Pdf::loadView('pdf.consulta', compact('consulta', 'empresa'))
            ->setPaper('letter');

        return $pdf->stream("consulta_{$consulta->id_consulta}.pdf");
    }
}
