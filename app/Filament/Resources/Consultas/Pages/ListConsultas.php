<?php

namespace App\Filament\Resources\Consultas\Pages;

use App\Filament\Resources\Consultas\ConsultaResource;
use App\Models\Empleado;
use App\Models\Especie;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListConsultas extends ListRecords
{
    protected static string $resource = ConsultaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modal()
                ->modalWidth(Width::SixExtraLarge),

            // 📊 REPORTE DE MORBILIDAD Y DIAGNÓSTICOS
            Action::make('reporte_morbilidad')
                ->label('Reporte de Morbilidad')
                ->icon('heroicon-o-chart-pie')
                ->color('info')
                ->modalHeading('Informe Epidemiológico y Morbilidad Clínica')
                ->modalDescription('Analice los diagnósticos más frecuentes, prevalencia y distribución por especie.')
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

                    Select::make('id_especie')
                        ->label('Especie')
                        ->options(fn () => Especie::all()->pluck('nombre', 'id_especie'))
                        ->searchable()
                        ->placeholder('Todas las especies'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.morbilidad.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Reporte de Morbilidad Generado')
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

            // 👨‍⚕️ REPORTE DE PRODUCTIVIDAD MÉDICA
            Action::make('reporte_productividad')
                ->label('Productividad Médica')
                ->icon('heroicon-o-user-group')
                ->color('success')
                ->modalHeading('Reporte de Productividad y Desempeño Médico')
                ->modalDescription('Consulte las consultas atendidas, efectividad diagnóstica y recetas formuladas por veterinario.')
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
                        ->label('Médico Veterinario')
                        ->options(fn () => Empleado::query()->where('activo', true)->get()->pluck('nombre_completo', 'id_empleado'))
                        ->searchable()
                        ->placeholder('Todo el equipo médico'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.productividad.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Reporte de Productividad Generado')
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
