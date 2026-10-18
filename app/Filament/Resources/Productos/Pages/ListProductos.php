<?php

namespace App\Filament\Resources\Productos\Pages;

use App\Filament\Resources\Productos\ProductoResource;
use App\Models\Categoria;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListProductos extends ListRecords
{
    protected static string $resource = ProductoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modal(),

            // 📦 VALORIZACIÓN Y CATÁLOGO DE INVENTARIO (LANDSCAPE)
            Action::make('catalogo_valorizado')
                ->label('Valorización de Stock')
                ->icon('heroicon-o-archive-box')
                ->color('info')
                ->modalHeading('Catálogo y Valorización Total de Inventario')
                ->modalDescription('Filtre por categoría y nivel de existencia para generar el reporte de capital en stock en PDF.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    Select::make('id_categoria')
                        ->label('Categoría de Almacén')
                        ->options(fn () => Categoria::query()->pluck('nombre', 'id_categoria'))
                        ->placeholder('Todas las categorías'),

                    Select::make('estado_stock')
                        ->label('Nivel de Existencia')
                        ->options([
                            'disponible' => 'Disponible / Stock Óptimo',
                            'bajo'       => 'Bajo Stock (≤ Mínimo)',
                            'agotado'    => 'Agotados (Stock = 0)',
                        ])
                        ->placeholder('Todas las existencias'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.inventario.stock.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Catálogo de Stock Generado')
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

            // ⚠️ ALERTA DE STOCK MÍNIMO Y REPOSICIÓN (PORTRAIT)
            Action::make('stock_minimo')
                ->label('Alerta Stock Mínimo')
                ->icon('heroicon-o-exclamation-triangle')
                ->color('danger')
                ->modalHeading('Alerta de Stock Mínimo y Sugerido de Compras')
                ->modalDescription('Identifique artículos con stock comprometido y el cálculo de inversión requerida para reponerlos.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    Select::make('id_categoria')
                        ->label('Filtrar por Categoría')
                        ->options(fn () => Categoria::query()->pluck('nombre', 'id_categoria'))
                        ->placeholder('Todas las categorías'),

                    Checkbox::make('solo_agotados')
                        ->label('Filtrar exclusivamente productos totalmente agotados (Stock = 0)'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.inventario.stock-minimo.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Reporte de Stock Mínimo Generado')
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

            // ⏳ FARMACOVIGILANCIA: AUDITORÍA DE LOTES Y VENCIMIENTOS (PORTRAIT)
            Action::make('vencimientos_farmacia')
                ->label('Auditoría Vencimientos')
                ->icon('heroicon-o-clock')
                ->color('warning')
                ->modalHeading('Farmacovigilancia y Auditoría de Vencimientos')
                ->modalDescription('Consulte lotes caducados o próximos a vencer para prevención de mermas y control sanitario.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    Select::make('dias_anticipacion')
                        ->label('Ventana de Caducidad')
                        ->options([
                            '30'  => 'Próximos 30 días (Crítico / Rotación inmediata)',
                            '60'  => 'Próximos 60 días (Bimestral)',
                            '90'  => 'Próximos 90 días (Trimestral)',
                            '180' => 'Próximos 6 meses',
                        ])
                        ->default('60')
                        ->required(),

                    Select::make('id_categoria')
                        ->label('Categoría / Departamento')
                        ->options(fn () => Categoria::query()->pluck('nombre', 'id_categoria'))
                        ->placeholder('Todas las categorías'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.inventario.vencimientos.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Auditoría de Vencimientos Generada')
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
