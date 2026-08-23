<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Consulta;
use Illuminate\Support\Facades\DB;

class ConsultasChart extends ChartWidget
{
    protected  ?string $heading = 'Consultas Clínicas Mensuales (Año en Curso)';
    protected  ?string $maxHeight = '280px';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $consultas = Consulta::select(
            DB::raw('COUNT(id_consulta) as total'),
            DB::raw('MONTH(created_at) as mes')
        )
        ->whereYear('created_at', date('Y'))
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
}
