<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Empresa;
use App\Models\Producto;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InventarioReporteController extends Controller
{
    /**
     * Catálogo General y Valorización de Inventario / Stock Valorizado (Landscape)
     */
    public function exportPdf(Request $request)
    {
        $empresa = Empresa::current();

        $idCategoria = $request->input('id_categoria');
        $estadoStock = $request->input('estado_stock');

        $query = Producto::with('categoria')->where('activo', true);

        if (!empty($idCategoria)) {
            $query->where('id_categoria', $idCategoria);
        }

        if ($estadoStock === 'disponible') {
            $query->where('stock_actual', '>', 0)
                  ->whereColumn('stock_actual', '>', 'stock_minimo');
        } elseif ($estadoStock === 'bajo') {
            $query->where('stock_actual', '>', 0)
                  ->whereColumn('stock_actual', '<=', 'stock_minimo');
        } elseif ($estadoStock === 'agotado') {
            $query->where('stock_actual', '<=', 0);
        }

        $productos = $query->orderBy('id_categoria', 'asc')
            ->orderBy('nombre', 'asc')
            ->get();

        // Cálculo de valorización por ítem
        $productos->each(function ($p) {
            $p->valor_stock = max(0, $p->stock_actual) * (float) $p->precio_venta;
        });

        // Métricas e Indicadores Clave (KPIs)
        $totalItems = $productos->count();
        $totalUnidades = (int) $productos->sum('stock_actual');
        $valorTotalInventario = (float) $productos->sum('valor_stock');

        $itemsBajoStock = $productos->filter(fn ($p) => $p->stock_actual > 0 && $p->stock_actual <= $p->stock_minimo)->count();
        $itemsAgotados = $productos->filter(fn ($p) => $p->stock_actual <= 0)->count();

        // Resumen por Categoría
        $resumenCategorias = $productos->groupBy(function ($p) {
            return $p->nombre_categoria ?? 'Sin Categoría';
        })->map(function ($items, $nombreCat) use ($valorTotalInventario) {
            $val = (float) $items->sum('valor_stock');
            return [
                'nombre' => $nombreCat,
                'items' => $items->count(),
                'unidades' => $items->sum('stock_actual'),
                'valor' => $val,
                'porcentaje' => $valorTotalInventario > 0 ? round(($val / $valorTotalInventario) * 100, 1) : 0,
            ];
        })->sortByDesc('valor');

        $categoriaFiltro = $idCategoria ? Categoria::find($idCategoria) : null;

        $pdf = Pdf::loadView('pdf.reportes.inventario_stock', compact(
            'empresa',
            'productos',
            'categoriaFiltro',
            'estadoStock',
            'totalItems',
            'totalUnidades',
            'valorTotalInventario',
            'itemsBajoStock',
            'itemsAgotados',
            'resumenCategorias'
        ))->setPaper('letter', 'landscape');

        return $pdf->stream("inventario_valorizado_" . now()->format('Ymd') . ".pdf");
    }

    /**
     * Alerta de Stock Mínimo y Sugerido de Compras / Reposición (Portrait)
     */
    public function stockMinimoPdf(Request $request)
    {
        $empresa = Empresa::current();

        $idCategoria = $request->input('id_categoria');
        $soloAgotados = $request->boolean('solo_agotados');

        $query = Producto::with('categoria')->where('activo', true);

        if ($soloAgotados) {
            $query->where('stock_actual', '<=', 0);
        } else {
            $query->whereColumn('stock_actual', '<=', 'stock_minimo');
        }

        if (!empty($idCategoria)) {
            $query->where('id_categoria', $idCategoria);
        }

        $productos = $query->orderBy('stock_actual', 'asc')
            ->orderBy('nombre', 'asc')
            ->get();

        // Cálculo de unidades faltantes e inversión estimada
        $productos->each(function ($p) {
            $p->unidades_faltantes = max(1, $p->stock_minimo - max(0, $p->stock_actual));
            $p->inversion_estimada = $p->unidades_faltantes * (float) $p->precio_venta;
        });

        $totalItemsReposicion = $productos->count();
        $totalAgotados = $productos->filter(fn ($p) => $p->stock_actual <= 0)->count();
        $totalUnidadesFaltantes = (int) $productos->sum('unidades_faltantes');
        $inversionTotalEstimada = (float) $productos->sum('inversion_estimada');

        $categoriaFiltro = $idCategoria ? Categoria::find($idCategoria) : null;

        $pdf = Pdf::loadView('pdf.reportes.inventario_stock_minimo', compact(
            'empresa',
            'productos',
            'categoriaFiltro',
            'soloAgotados',
            'totalItemsReposicion',
            'totalAgotados',
            'totalUnidadesFaltantes',
            'inversionTotalEstimada'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("stock_minimo_reposicion_" . now()->format('Ymd') . ".pdf");
    }

    /**
     * Farmacovigilancia: Auditoría de Lotes y Fármacos Próximos a Vencer (Portrait)
     */
    public function vencimientosPdf(Request $request)
    {
        $empresa = Empresa::current();

        $diasAnticipacion = (int) $request->input('dias_anticipacion', 60);
        $idCategoria = $request->input('id_categoria');

        $fechaCorte = now()->addDays($diasAnticipacion)->endOfDay();

        $query = Producto::with('categoria')
            ->where('activo', true)
            ->whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento', '<=', $fechaCorte);

        if (!empty($idCategoria)) {
            $query->where('id_categoria', $idCategoria);
        }

        $productos = $query->orderBy('fecha_vencimiento', 'asc')
            ->orderBy('nombre', 'asc')
            ->get();

        $hoy = now()->startOfDay();

        $productos->each(function ($p) use ($hoy) {
            $fVenc = Carbon::parse($p->fecha_vencimiento)->startOfDay();
            $dias = (int) $hoy->diffInDays($fVenc, false);
            $p->dias_vencimiento = $dias;
            $p->is_vencido = $dias < 0;
            $p->valor_en_riesgo = max(0, $p->stock_actual) * (float) $p->precio_venta;
        });

        $totalLotesRiesgo = $productos->count();
        $lotesVencidos = $productos->filter(fn ($p) => $p->is_vencido)->count();
        $lotesProximos30 = $productos->filter(fn ($p) => !$p->is_vencido && $p->dias_vencimiento <= 30)->count();
        $valorTotalEnRiesgo = (float) $productos->sum('valor_en_riesgo');

        $categoriaFiltro = $idCategoria ? Categoria::find($idCategoria) : null;

        $pdf = Pdf::loadView('pdf.reportes.inventario_vencimientos', compact(
            'empresa',
            'productos',
            'diasAnticipacion',
            'categoriaFiltro',
            'totalLotesRiesgo',
            'lotesVencidos',
            'lotesProximos30',
            'valorTotalEnRiesgo'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream("auditoria_vencimientos_" . now()->format('Ymd') . ".pdf");
    }
}
