<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Factura;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class FacturaPdfController extends Controller
{
    public function show(Factura $factura)
    {
        $empresa = Empresa::current();

        $factura->load([
            'cliente',
            'mascota.raza.especie',
            'consulta.veterinario',
            'detalles.producto',
        ]);

        $pdf = Pdf::loadView('pdf.factura', compact('factura', 'empresa'))
            ->setPaper('letter');

        return $pdf->stream("factura_{$factura->numero_factura}.pdf");
    }
}
