<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Mascotas\MascotaResource;
use App\Models\Mascota;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Js;

class MascotasEspeciesChart extends ChartWidget
{
    protected ?string $heading = 'Distribución de Pacientes por Especie';

    protected ?string $maxHeight = '360px';

    protected int|string|array $columnSpan = ['default' => 1, 'xl' => 4];

    protected static ?int $sort = 4;

    public static function canView(): bool
    {
        return auth()->user()?->can('ver_mascotas') ?? false;
    }

    protected function getData(): array
    {
        $distribution = Mascota::join('razas', 'mascotas.id_raza', '=', 'razas.id_raza')
            ->join('especies', 'razas.id_especie', '=', 'especies.id_especie')
            ->select('especies.nombre as especie', DB::raw('COUNT(mascotas.id_mascota) as total'))
            ->groupBy('especies.nombre')
            ->pluck('total', 'especie')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Pacientes',
                    'data' => array_values($distribution),
                    'backgroundColor' => [
                        '#10b981', // emerald
                        '#3b82f6', // blue
                        '#f59e0b', // amber
                        '#ec4899', // pink
                        '#8b5cf6', // purple
                        '#6b7280', // gray
                    ],
                ],
            ],
            'labels' => array_keys($distribution),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array|RawJs|null
    {
        $url = Js::from(MascotaResource::getUrl('index'));

        return RawJs::make("{ interaction: { mode: 'nearest', intersect: false }, pointHitRadius: 12, onClick: (event, elements, chart) => { if (elements.length) window.location.assign({$url}); }, onHover: (event, elements, chart) => { chart.canvas.style.cursor = elements.length ? 'pointer' : 'default'; } }");
    }
}
