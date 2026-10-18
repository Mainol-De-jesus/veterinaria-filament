<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\Factura;
use App\Models\FacturaDetalle;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacturacionReporteController extends Controller
{
    /**
     * Libro General de Ventas e Ingresos por Período (Landscape)
     */
    public function exportPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $estado = $request->input('estado');
        $idCliente = $request->input('id_cliente');

        $query = Factura::with([
            'cliente',
            'mascota.raza.especie',
            'detalles.producto',
        ])
        ->whereBetween('fecha_emision', [
            Carbon::parse($fechaInicio)->toDateString(),
            Carbon::parse($fechaFin)->toDateString(),
        ]);

        if (!empty($estado)) {
            $query->where('estado', $estado);
        }

        if (!empty($idCliente)) {
            $query->where('id_cliente', $idCliente);
        }

        $facturas = $query->orderBy('fecha_emision', 'asc')
            ->orderBy('id_factura', 'asc')
            ->get();

        // Métricas e Indicadores Clave (KPIs)
        $totalFacturas = $facturas->count();
        $activas = $facturas->filter(fn ($f) => strtolower($f->estado) !== 'anulada');

        $totalFacturado = (float) $activas->sum('total');
        $totalCobrado = (float) $facturas->filter(fn ($f) => strtolower($f->estado) === 'pagada')->sum('total');
        $totalPendiente = (float) $facturas->filter(fn ($f) => strtolower($f->estado) === 'pendiente')->sum('total');
        $totalAnulado = (float) $facturas->filter(fn ($f) => strtolower($f->estado) === 'anulada')->sum('total');

        $ticketPromedio = $activas->count() > 0
            ? round($totalFacturado / $activas->count(), 2)
            : 0;

        $clienteFiltro = $idCliente ? Cliente::find($idCliente) : null;

        $pdf = Pdf::loadView('pdf.reportes.ventas_periodo', compact(
            'empresa',
            'facturas',
            'fechaInicio',
            'fechaFin',
            'estado',
            'idCliente',
            'clienteFiltro',
            'totalFacturas',
            'totalFacturado',
            'totalCobrado',
            'totalPendiente',
            'totalAnulado',
            'ticketPromedio'
        ))->setPaper('letter', 'landscape');

        return $pdf->stream("reporte_ventas_{$fechaInicio}_{$fechaFin}.pdf");
    }

    /**
     * Informe de Cuentas por Cobrar y Antigüedad de Saldos (Portrait)
     */
    public function cuentasPorCobrarPdf(Request $request)
    {
        $empresa = Empresa::current();

        $idCliente = $request->input('id_cliente');

        $query = Factura::with([
            'cliente',
            'mascota.raza.especie',
            'detalles',
        ])
        ->where('estado', 'pendiente');

        if (!empty($idCliente)) {
            $query->where('id_cliente', $idCliente);
        }

        $facturasPendientes = $query->orderBy('fecha_emision', 'asc')->get();

        // Cálculo de días de antigüedad y clasificación en tramos
        $hoy = now()->startOfDay();

        $tramo0a30 = collect();
        $tramo31a60 = collect();
        $tramo61a90 = collect();
        $tramoMas90 = collect();

        foreach ($facturasPendientes as $factura) {
            $emision = Carbon::parse($factura->fecha_emision)->startOfDay();
            $dias = (int) $emision->diffInDays($hoy, false);
            $factura->dias_antiguedad = max(0, $dias);

            if ($factura->dias_antiguedad <= 30) {
                $factura->tramo = '0 - 30 días';
                $tramo0a30->push($factura);
            } elseif ($factura->dias_antiguedad <= 60) {
                $factura->tramo = '31 - 60 días';
                $tramo31a60->push($factura);
            } elseif ($factura->dias_antiguedad <= 90) {
                $factura->tramo = '61 - 90 días';
                $tramo61a90->push($factura);
            } else {
                $factura->tramo = '> 90 días';
                $tramoMas90->push($factura);
            }
        }

        $totalDeuda = (float) $facturasPendientes->sum('total');
        $monto0a30 = (float) $tramo0a30->sum('total');
        $monto31a60 = (float) $tramo31a60->sum('total');
        $monto61a90 = (float) $tramo61a90->sum('total');
        $montoMas90 = (float) $tramoMas90->sum('total');

        $totalVencido = $monto31a60 + $monto61a90 + $montoMas90;
        $porcentajeVencido = $totalDeuda > 0 ? round(($totalVencido / $totalDeuda) * 100, 1) : 0;

        $clienteFiltro = $idCliente ? Cliente::find($idCliente) : null;

        $pdf = Pdf::loadView('pdf.reportes.cuentas_por_cobrar', compact(
            'empresa',
            'facturasPendientes',
            'clienteFiltro',
            'totalDeuda',
            'monto0a30',
            'monto31a60',
            'monto61a90',
            'montoMas90',
            'totalVencido',
            'porcentajeVencido'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("cuentas_por_cobrar_" . now()->format('Ymd') . ".pdf");
    }

    /**
     * Ranking de Rentabilidad por Conceptos y Medicamentos (Portrait)
     */
    public function rentabilidadServiciosPdf(Request $request)
    {
        $empresa = Empresa::current();

        $fechaInicio = $request->input('fecha_inicio', now()->subMonths(3)->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $limite = (int) $request->input('limite', 15);

        // Agrupación de ítems facturados en facturas no anuladas
        $ranking = FacturaDetalle::query()
            ->join('facturas', 'factura_detalles.id_factura', '=', 'facturas.id_factura')
            ->whereNull('facturas.deleted_at')
            ->where('facturas.estado', '!=', 'anulada')
            ->whereBetween('facturas.fecha_emision', [
                Carbon::parse($fechaInicio)->toDateString(),
                Carbon::parse($fechaFin)->toDateString(),
            ])
            ->select(
                'factura_detalles.concepto',
                DB::raw('SUM(factura_detalles.cantidad) as total_unidades'),
                DB::raw('SUM(factura_detalles.subtotal) as total_recaudado'),
                DB::raw('AVG(factura_detalles.precio_unitario) as precio_promedio')
            )
            ->groupBy('factura_detalles.concepto')
            ->orderByDesc('total_recaudado')
            ->limit($limite)
            ->get();

        $totalGeneralRecaudado = (float) $ranking->sum('total_recaudado');
        $totalGeneralUnidades = (int) $ranking->sum('total_unidades');

        $ranking->each(function ($item) use ($totalGeneralRecaudado) {
            $item->porcentaje_ingresos = $totalGeneralRecaudado > 0
                ? round(($item->total_recaudado / $totalGeneralRecaudado) * 100, 1)
                : 0;
        });

        $pdf = Pdf::loadView('pdf.reportes.ventas_servicios', compact(
            'empresa',
            'ranking',
            'fechaInicio',
            'fechaFin',
            'totalGeneralRecaudado',
            'totalGeneralUnidades'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("ranking_servicios_{$fechaInicio}_{$fechaFin}.pdf");
    }
}
