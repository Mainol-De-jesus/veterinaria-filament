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
            Stat::make('Total Mascotas', Mascota::count())
                ->description('Pacientes registrados')
                ->descriptionIcon('heroicon-m-heart')
                ->color('success'),
            Stat::make('Citas para Hoy', Cita::whereDate('fecha_hora', today())->count())
                ->description('Pendientes de atención')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),
            Stat::make('Hospitalizaciones Activas', Hospitalizacion::where('estado', 'activa')->count())
                ->description('Pacientes internados')
                ->descriptionIcon('heroicon-m-home')
                ->color('danger'),
            Stat::make('Vacunas esta Semana', Vacunacion::whereBetween('proxima_fecha', [now()->startOfWeek(), now()->endOfWeek()])->count())
                ->description('Refuerzos programados')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('info'),
        ];
    }
}
