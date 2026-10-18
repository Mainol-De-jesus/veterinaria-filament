<?php

namespace App\Filament\Resources\Citas\Pages;

use App\Filament\Resources\Citas\CitaResource;
use App\Models\Empleado;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListCitas extends ListRecords
{
    protected static string $resource = CitaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modal(),

            Action::make('reporte_citas')
                ->label('Reporte de Agenda')
                ->icon('heroicon-o-document-chart-bar')
                ->color('info')
                ->modalHeading('Reporte Ejecutivo de Citas y Agenda')
                ->modalDescription('Filtre el período y los parámetros deseados para generar el documento PDF institucional.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    DatePicker::make('fecha_inicio')
                        ->label('Fecha Inicial')
                        ->default(now()->startOfMonth())
                        ->required(),

                    DatePicker::make('fecha_fin')
                        ->label('Fecha Final')
                        ->default(now()->endOfMonth())
                        ->required(),

                    Select::make('id_empleado')
                        ->label('Médico Veterinario')
                        ->options(fn () => Empleado::query()->where('activo', true)->get()->pluck('nombre_completo', 'id_empleado'))
                        ->searchable()
                        ->placeholder('Todos los veterinarios'),

                    Select::make('estado')
                        ->label('Estado de la Cita')
                        ->options([
                            'pendiente'  => 'Pendiente',
                            'confirmada' => 'Confirmada',
                            'atendida'   => 'Atendida',
                            'cancelada'  => 'Cancelada',
                        ])
                        ->placeholder('Todos los estados'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.citas.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Reporte de Agenda Generado')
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
