<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Cirugias\CirugiasResource;
use App\Filament\Resources\Citas\CitaResource;
use App\Filament\Resources\Facturas\FacturaResource;
use App\Filament\Resources\Hospitalizacions\HospitalizacionResource;
use App\Filament\Resources\Mascotas\MascotaResource;
use App\Filament\Resources\Productos\ProductoResource;
use App\Models\Cita;
use App\Models\Factura;
use App\Models\Hospitalizacion;
use App\Models\Mascota;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected int|array|null $columns = ['default' => 3, 'xl' => 6];

    public static function canView(): bool
    {
        return auth()->user()?->hasAnyPermission([
            'ver_facturas',
            'ver_citas',
            'ver_hospitalizaciones',
            'ver_cirugias',
            'ver_productos',
            'ver_mascotas',
        ]) ?? false;
    }

    protected function getStats(): array
    {
        $user = auth()->user();
        $stats = [];

        if ($user?->can('ver_facturas')) {
            $inicioMes = now()->startOfMonth();
            $facturacionMes = Factura::query()
                ->where('fecha_emision', '>=', $inicioMes)
                ->where('fecha_emision', '<', $inicioMes->copy()->addMonth())
                ->where('estado', 'pagada')
                ->sum('total');

            $stats[] = Stat::make('Facturación del Mes', 'RD$ '.number_format((float) $facturacionMes, 2, '.', ','))
                ->description('Ingresos cobrados')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->url(FacturaResource::getUrl('index'));
        }

        if ($user?->can('ver_citas')) {
            $inicioDia = today();
            $citasHoy = Cita::query()
                ->where('fecha_hora', '>=', $inicioDia)
                ->where('fecha_hora', '<', $inicioDia->copy()->addDay())
                ->count();

            $stats[] = Stat::make('Citas para Hoy', $citasHoy)
                ->description('Agenda del día')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning')
                ->url(CitaResource::getUrl('index'));
        }

        if ($user?->can('ver_hospitalizaciones')) {
            $stats[] = Stat::make('Hospitalizaciones Activas', Hospitalizacion::where('estado', 'activa')->count())
                ->description('Pacientes internados')
                ->descriptionIcon('heroicon-m-home')
                ->color('danger')
                ->url(HospitalizacionResource::getUrl('index'));
        }

        if ($user?->can('ver_cirugias')) {
            $stats[] = Stat::make('Cirugías Programadas', \App\Models\Cirugia::whereNotIn('estado', ['realizada', 'cancelada'])->count())
                ->description('Pendientes de quirófano')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('info')
                ->url(CirugiasResource::getUrl('index'));
        }

        if ($user?->can('ver_productos')) {
            $productosBajoStock = \App\Models\Producto::whereColumn('stock_actual', '<=', 'stock_minimo')->count();

            $stats[] = Stat::make('Alerta Farmacia', $productosBajoStock)
                ->description('Productos bajo stock mín.')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($productosBajoStock > 0 ? 'danger' : 'success')
                ->url(ProductoResource::getUrl('index'));
        }

        if ($user?->can('ver_mascotas')) {
            $stats[] = Stat::make('Total Pacientes', Mascota::count())
                ->description('Mascotas registradas')
                ->descriptionIcon('heroicon-m-heart')
                ->color('primary')
                ->url(MascotaResource::getUrl('index'));
        }

        return $stats;
    }
}
