<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class FacturaPdfController extends Controller
{
    public function show(Factura $factura)
    {
        $factura->load([
            'cliente',
            'mascota',
            'detalles.producto',
        ]);

        $pdf = Pdf::loadView('pdf.factura', compact('factura'))
            ->setPaper('letter');

        return $pdf->stream("factura_{$factura->numero_factura}.pdf");
    }
}
