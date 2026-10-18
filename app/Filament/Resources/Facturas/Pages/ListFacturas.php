<?php

namespace App\Filament\Resources\Facturas\Pages;

use App\Filament\Resources\Facturas\FacturaResource;
use App\Models\Cliente;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListFacturas extends ListRecords
{
    protected static string $resource = FacturaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modal(),

            // 📊 LIBRO GENERAL DE VENTAS E INGRESOS (LANDSCAPE)
            Action::make('libro_ventas')
                ->label('Libro de Ventas')
                ->icon('heroicon-o-document-chart-bar')
                ->color('info')
                ->modalHeading('Libro General de Ventas e Ingresos')
                ->modalDescription('Filtre el período y los parámetros de facturación deseados para generar el libro de ventas en PDF.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    DatePicker::make('fecha_inicio')
                        ->label('Fecha Inicial')
                        ->default(now()->subMonths(3)->startOfMonth())
                        ->required(),

                    DatePicker::make('fecha_fin')
                        ->label('Fecha Final')
                        ->default(now()->endOfMonth())
                        ->required(),

                    Select::make('estado')
                        ->label('Estado de Pago')
                        ->options([
                            'pagada'    => 'Pagadas / Efectivas',
                            'pendiente' => 'Pendientes por Cobrar',
                            'anulada'   => 'Anuladas / Canceladas',
                        ])
                        ->placeholder('Todos los estados'),

                    Select::make('id_cliente')
                        ->label('Cliente Específico')
                        ->options(fn () => Cliente::all()->pluck('nombre_completo', 'id_cliente'))
                        ->searchable()
                        ->placeholder('Todos los clientes'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.facturacion.ventas.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Libro de Ventas Generado')
                        ->success()
                        ->body('Haga clic abajo si su navegador no abrió la pestaña automáticamente.')
                        ->actions([
                            Action::make('abrir')
                                ->label('Abrir PDF')
                                ->icon('heroicon-o-document-arrow-down')
                                ->url($url, shouldOpenInNewTab: true)
                                ->button(),
                        ])
                        ->send();
                }),

            // 💰 INFORME DE CUENTAS POR COBRAR Y ANTIGÜEDAD DE SALDOS (PORTRAIT)
            Action::make('cuentas_por_cobrar')
                ->label('Cuentas por Cobrar')
                ->icon('heroicon-o-currency-dollar')
                ->color('warning')
                ->modalHeading('Cuentas por Cobrar y Antigüedad de Saldos')
                ->modalDescription('Audite las facturas pendientes de cobro clasificadas por tramos de vencimiento para gestión de cobranza.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    Select::make('id_cliente')
                        ->label('Filtrar por Cliente')
                        ->options(fn () => Cliente::all()->pluck('nombre_completo', 'id_cliente'))
                        ->searchable()
                        ->placeholder('Todos los clientes con deuda'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.facturacion.cuentas-por-cobrar.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Cuentas por Cobrar Generado')
                        ->success()
                        ->body('Haga clic abajo si su navegador no abrió la pestaña automáticamente.')
                        ->actions([
                            Action::make('abrir')
                                ->label('Abrir PDF')
                                ->icon('heroicon-o-document-arrow-down')
                                ->url($url, shouldOpenInNewTab: true)
                                ->button(),
                        ])
                        ->send();
                }),

            // 📈 RANKING DE RENTABILIDAD POR CONCEPTOS / SERVICIOS (PORTRAIT)
            Action::make('ranking_servicios')
                ->label('Ranking Rentabilidad')
                ->icon('heroicon-o-arrow-trending-up')
                ->color('success')
                ->modalHeading('Ranking de Rentabilidad de Servicios y Medicamentos')
                ->modalDescription('Consulte los conceptos más demandados y con mayor facturación en el período.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    DatePicker::make('fecha_inicio')
                        ->label('Fecha Inicial')
                        ->default(now()->subMonths(3)->startOfMonth())
                        ->required(),

                    DatePicker::make('fecha_fin')
                        ->label('Fecha Final')
                        ->default(now()->endOfMonth())
                        ->required(),

                    Select::make('limite')
                        ->label('Top a Mostrar')
                        ->options([
                            '10' => 'Top 10 conceptos',
                            '15' => 'Top 15 conceptos',
                            '25' => 'Top 25 conceptos',
                            '50' => 'Top 50 conceptos',
                        ])
                        ->default('15')
                        ->required(),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.facturacion.rentabilidad.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Ranking de Rentabilidad Generado')
                        ->success()
                        ->body('Haga clic abajo si su navegador no abrió la pestaña automáticamente.')
                        ->actions([
                            Action::make('abrir')
                                ->label('Abrir PDF')
                                ->icon('heroicon-o-document-arrow-down')
                                ->url($url, shouldOpenInNewTab: true)
                                ->button(),
                        ])
                        ->send();
                }),
        ];
    }
}
