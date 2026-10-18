<?php

namespace App\Filament\Resources\Hospitalizacions\Pages;

use App\Filament\Resources\Hospitalizacions\HospitalizacionResource;
use App\Models\Hospitalizacion;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListHospitalizacions extends ListRecords
{
    protected static string $resource = HospitalizacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modal(),

            // 🏥 CENSO Y OCUPACIÓN HOSPITALARIA (LANDSCAPE)
            Action::make('censo_hospitalizacion')
                ->label('Censo Hospitalario')
                ->icon('heroicon-o-building-office-2')
                ->color('info')
                ->modalHeading('Censo General y Ocupación Hospitalaria')
                ->modalDescription('Filtre el período y los parámetros deseados para generar el censo de hospitalización en PDF.')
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

                    Select::make('sala')
                        ->label('Sala / Área')
                        ->options(fn () => Hospitalizacion::query()->whereNotNull('sala')->distinct()->pluck('sala', 'sala'))
                        ->placeholder('Todas las salas'),

                    Select::make('estado')
                        ->label('Estado del Paciente')
                        ->options([
                            'activa'    => 'Activas / En Sala',
                            'alta'      => 'Dadas de Alta',
                            'fallecido' => 'Fallecidos',
                            'cancelada' => 'Canceladas',
                        ])
                        ->placeholder('Todos los estados'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.hospitalizaciones.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Censo Hospitalario Generado')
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

            // 📊 AUDITORÍA Y ESTADÍSTICAS HOSPITALARIAS (PORTRAIT)
            Action::make('estadisticas_hospitalarias')
                ->label('Estadísticas Hospitalarias')
                ->icon('heroicon-o-chart-pie')
                ->color('success')
                ->modalHeading('Estadísticas y Morbilidad Hospitalaria')
                ->modalDescription('Consulte la distribución por modalidad de internación, estancias promedio y causas frecuentes.')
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
                    $url = route('reportes.hospitalizaciones.estadisticas.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Estadísticas Hospitalarias Generadas')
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
