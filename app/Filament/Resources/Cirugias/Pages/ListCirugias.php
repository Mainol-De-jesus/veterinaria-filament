<?php

namespace App\Filament\Resources\Cirugias\Pages;

use App\Filament\Resources\Cirugias\CirugiasResource;
use App\Models\Empleado;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListCirugias extends ListRecords
{
    protected static string $resource = CirugiasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modal(),

            // 📋 REPORTE GENERAL DE QUIRÓFANO (LANDSCAPE)
            Action::make('reporte_quirofano')
                ->label('Reporte de Quirófano')
                ->icon('heroicon-o-document-chart-bar')
                ->color('info')
                ->modalHeading('Reporte General de Quirófano e Intervenciones')
                ->modalDescription('Filtre el período y los parámetros deseados para generar el libro de cirugías en PDF.')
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

                    Select::make('id_empleado')
                        ->label('Cirujano Principal')
                        ->options(fn () => Empleado::query()->where('activo', true)->get()->pluck('nombre_completo', 'id_empleado'))
                        ->searchable()
                        ->placeholder('Todos los cirujanos'),

                    Select::make('estado')
                        ->label('Estado Quirúrgico')
                        ->options([
                            'programada' => 'Programada',
                            'en_proceso' => 'En Proceso',
                            'finalizada' => 'Finalizada',
                            'cancelada'  => 'Cancelada',
                        ])
                        ->placeholder('Todos los estados'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.cirugias.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Libro de Quirófano Generado')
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

            // 📊 AUDITORÍA Y ESTADÍSTICAS QUIRÚRGICAS (PORTRAIT)
            Action::make('estadisticas_quirofano')
                ->label('Estadísticas Quirúrgicas')
                ->icon('heroicon-o-chart-pie')
                ->color('success')
                ->modalHeading('Auditoría Estadística y Complicaciones Quirúrgicas')
                ->modalDescription('Consulte la prevalencia de procedimientos, tipos de anestesia y reporte de complicaciones.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    DatePicker::make('fecha_inicio')
                        ->label('Fecha Inicial')
                        ->default(now()->subMonths(6)->startOfMonth())
                        ->required(),

                    DatePicker::make('fecha_fin')
                        ->label('Fecha Final')
                        ->default(now()->endOfMonth())
                        ->required(),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.cirugias.estadisticas.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Estadísticas Quirúrgicas Generadas')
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
