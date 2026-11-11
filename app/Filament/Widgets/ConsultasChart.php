<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Consultas\ConsultaResource;
use App\Models\Consulta;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Js;

class ConsultasChart extends ChartWidget
{
    protected ?string $heading = 'Consultas Clínicas Mensuales (Año en Curso)';

    protected ?string $maxHeight = '360px';

    protected int|string|array $columnSpan = ['default' => 1, 'xl' => 8];

    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return auth()->user()?->can('ver_consultas') ?? false;
    }

    protected function getData(): array
    {
        $startOfYear = now()->startOfYear();

        $consultas = Consulta::select(
            DB::raw('COUNT(id_consulta) as total'),
            DB::raw('MONTH(created_at) as mes')
        )
            ->where('created_at', '>=', $startOfYear)
            ->where('created_at', '<', $startOfYear->copy()->addYear())
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes')
            ->toArray();

        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $data[] = $consultas[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Consultas clínicas',
                    'data' => $data,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => 'start',
                    'tension' => 0.4,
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
        $url = Js::from(ConsultaResource::getUrl('index'));

        return RawJs::make("{ interaction: { mode: 'nearest', intersect: false }, pointHitRadius: 12, onClick: (event, elements, chart) => { if (elements.length) window.location.assign({$url}); }, onHover: (event, elements, chart) => { chart.canvas.style.cursor = elements.length ? 'pointer' : 'default'; } }");
    }
}
