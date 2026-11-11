<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Facturas\FacturaResource;
use App\Models\Factura;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Js;

class FacturacionChart extends ChartWidget
{
    protected ?string $heading = 'Facturación mensual (año en curso)';

    protected ?string $maxHeight = '360px';

    protected int|string|array $columnSpan = ['default' => 1, 'xl' => 8];

    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()?->can('ver_facturas') ?? false;
    }

    protected function getData(): array
    {
        $startOfYear = now()->startOfYear();

        $facturacion = Factura::query()
            ->select(
                DB::raw('SUM(total) as total'),
                DB::raw('MONTH(fecha_emision) as mes')
            )
            ->where('estado', 'pagada')
            ->where('fecha_emision', '>=', $startOfYear)
            ->where('fecha_emision', '<', $startOfYear->copy()->addYear())
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes')
            ->toArray();

        $data = [];
        for ($month = 1; $month <= 12; $month++) {
            $data[] = (float) ($facturacion[$month] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Ingresos cobrados',
                    'data' => $data,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.12)',
                    'fill' => 'start',
                    'tension' => 0.35,
                ],
            ],
            'labels' => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array|RawJs|null
    {
        $url = Js::from(FacturaResource::getUrl('index'));

        return RawJs::make("{ interaction: { mode: 'nearest', intersect: false }, pointHitRadius: 12, plugins: { tooltip: { callbacks: { label: (context) => 'RD$ ' + new Intl.NumberFormat('es-DO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(context.parsed.y) } } }, scales: { y: { ticks: { callback: (value) => 'RD$ ' + new Intl.NumberFormat('es-DO', { maximumFractionDigits: 0 }).format(value) } } }, onClick: (event, elements, chart) => { if (elements.length) window.location.assign({$url}); }, onHover: (event, elements, chart) => { chart.canvas.style.cursor = elements.length ? 'pointer' : 'default'; } }");
    }
}
