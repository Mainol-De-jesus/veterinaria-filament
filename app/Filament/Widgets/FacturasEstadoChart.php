<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Facturas\FacturaResource;
use App\Models\Factura;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Js;

class FacturasEstadoChart extends ChartWidget
{
    protected ?string $heading = 'Estado de las facturas';

    protected ?string $maxHeight = '360px';

    protected int|string|array $columnSpan = ['default' => 1, 'xl' => 4];

    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return auth()->user()?->can('ver_facturas') ?? false;
    }

    protected function getData(): array
    {
        $invoicesByStatus = Factura::query()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->orderBy('estado')
            ->pluck('total', 'estado');

        $statusLabels = [
            'pagada' => 'Pagadas',
            'pendiente' => 'Pendientes',
            'parcial' => 'Parciales',
            'anulada' => 'Anuladas',
        ];

        $labels = [];
        $data = [];
        $backgroundColors = [];

        foreach ($invoicesByStatus as $status => $total) {
            $labels[] = $statusLabels[$status] ?? ucfirst($status);
            $data[] = (int) $total;
            $backgroundColors[] = match ($status) {
                'pagada' => '#10b981',
                'pendiente' => '#f59e0b',
                'parcial' => '#3b82f6',
                'anulada' => '#ef4444',
                default => '#94a3b8',
            };
        }

        return [
            'datasets' => [
                [
                    'label' => 'Facturas',
                    'data' => $data,
                    'backgroundColor' => $backgroundColors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array|RawJs|null
    {
        $url = Js::from(FacturaResource::getUrl('index'));

        return RawJs::make("{ interaction: { mode: 'nearest', intersect: false }, onClick: (event, elements, chart) => { if (elements.length) window.location.assign({$url}); }, onHover: (event, elements, chart) => { chart.canvas.style.cursor = elements.length ? 'pointer' : 'default'; } }");
    }
}
