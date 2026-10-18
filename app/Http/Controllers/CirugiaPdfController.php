<?php

namespace App\Http\Controllers;

use App\Models\Cirugia;
use App\Models\Empresa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CirugiaPdfController extends Controller
{
    /**
     * Protocolo Quirúrgico e Informe Operatorio Individual
     */
    public function protocolo(Cirugia $cirugia)
    {
        $empresa = Empresa::current();

        $cirugia->load([
            'mascota.cliente',
            'mascota.raza.especie',
            'cirujano.puesto',
            'hospitalizacion',
        ]);

        $pdf = Pdf::loadView('pdf.cirugias.protocolo', compact('cirugia', 'empresa'))
            ->setPaper('letter', 'portrait');

        return $pdf->stream("protocolo_quirurgico_{$cirugia->id_cirugia}.pdf");
    }

    /**
     * Documento Legal de Consentimiento Informado Quirúrgico y Anestésico
     */
    public function consentimiento(Cirugia $cirugia)
    {
        $empresa = Empresa::current();

        $cirugia->load([
            'mascota.cliente',
            'mascota.raza.especie',
            'cirujano.puesto',
        ]);

        $pdf = Pdf::loadView('pdf.cirugias.consentimiento', compact('cirugia', 'empresa'))
            ->setPaper('letter', 'portrait');

        return $pdf->stream("consentimiento_quirurgico_{$cirugia->id_cirugia}.pdf");
    }
}
