<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Mascota;
use Illuminate\Support\Facades\DB;

class MascotasEspeciesChart extends ChartWidget
{
    protected  ?string $heading = 'Distribución de Pacientes por Especie';
    protected  ?string $maxHeight = '280px';
    protected static ?int $sort = 3;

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
}
