<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Hospitalizacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HospitalizacionPdfController extends Controller
{
    /**
     * Expediente de Ingreso y Hoja de Monitoreo Hospitalario
     */
    public function hojaIngreso(Hospitalizacion $hospitalizacion)
    {
        $empresa = Empresa::current();

        $hospitalizacion->load([
            'mascota.cliente',
            'mascota.raza.especie',
            'veterinario.puesto',
            'cliente',
        ]);

        $inicio = Carbon::parse($hospitalizacion->fecha_ingreso);
        $fin = $hospitalizacion->fecha_alta ? Carbon::parse($hospitalizacion->fecha_alta) : now();
        $diasEstancia = max(1, $inicio->diffInDays($fin));

        $pdf = Pdf::loadView('pdf.hospitalizaciones.hoja_ingreso', compact(
            'hospitalizacion',
            'empresa',
            'diasEstancia'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("hoja_hospitalizacion_{$hospitalizacion->id_hospitalizacion}.pdf");
    }

    /**
     * Epicrisis y Resumen de Alta Hospitalaria
     */
    public function epicrisis(Hospitalizacion $hospitalizacion)
    {
        $empresa = Empresa::current();

        $hospitalizacion->load([
            'mascota.cliente',
            'mascota.raza.especie',
            'veterinario.puesto',
            'cliente',
        ]);

        $inicio = Carbon::parse($hospitalizacion->fecha_ingreso);
        $fin = $hospitalizacion->fecha_alta ? Carbon::parse($hospitalizacion->fecha_alta) : now();
        $diasEstancia = max(1, $inicio->diffInDays($fin));

        $pdf = Pdf::loadView('pdf.hospitalizaciones.epicrisis', compact(
            'hospitalizacion',
            'empresa',
            'diasEstancia'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("epicrisis_hospitalaria_{$hospitalizacion->id_hospitalizacion}.pdf");
    }
}
