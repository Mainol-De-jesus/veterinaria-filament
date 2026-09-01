<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Mascota;
use App\Models\Cita;
use App\Models\Hospitalizacion;
use App\Models\Vacunacion;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Facturación del Mes', '$' . number_format(\App\Models\Factura::whereMonth('fecha_emision', now()->month)->whereYear('fecha_emision', now()->year)->where('estado', 'pagada')->sum('total'), 2))
                ->description('Ingresos cobrados')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Citas para Hoy', Cita::whereDate('fecha_hora', today())->count())
                ->description('Agenda del día')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),

            Stat::make('Hospitalizaciones Activas', Hospitalizacion::where('estado', 'activa')->count())
                ->description('Pacientes internados')
                ->descriptionIcon('heroicon-m-home')
                ->color('danger'),

            Stat::make('Cirugías Programadas', \App\Models\Cirugia::whereNotIn('estado', ['realizada', 'cancelada'])->count())
                ->description('Pendientes de quirófano')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('info'),

            Stat::make('Alerta Farmacia', \App\Models\Producto::whereColumn('stock_actual', '<=', 'stock_minimo')->count())
                ->description('Productos bajo stock mín.')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color(fn () => \App\Models\Producto::whereColumn('stock_actual', '<=', 'stock_minimo')->count() > 0 ? 'danger' : 'success'),

            Stat::make('Total Pacientes', Mascota::count())
                ->description('Mascotas registradas')
                ->descriptionIcon('heroicon-m-heart')
                ->color('primary'),
        ];
    }
}
