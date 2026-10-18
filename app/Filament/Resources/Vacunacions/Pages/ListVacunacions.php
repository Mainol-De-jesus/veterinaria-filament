<?php

namespace App\Filament\Resources\Vacunacions\Pages;

use App\Filament\Resources\Vacunacions\VacunacionResource;
use App\Models\Especie;
use App\Models\Vacuna;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListVacunacions extends ListRecords
{
    protected static string $resource = VacunacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modal(),

            // 🛡️ REPORTE GENERAL DE VACUNACIONES Y MEDICINA PREVENTIVA (LANDSCAPE)
            Action::make('reporte_vacunaciones')
                ->label('Reporte de Vacunación')
                ->icon('heroicon-o-shield-check')
                ->color('info')
                ->modalHeading('Reporte de Vacunación y Medicina Preventiva')
                ->modalDescription('Filtre el período y los parámetros deseados para generar la auditoría de inmunizaciones en PDF.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    DatePicker::make('fecha_inicio')
                        ->label('Fecha Inicial')
                        ->default(now()->subMonths(2)->startOfMonth())
                        ->required(),

                    DatePicker::make('fecha_fin')
                        ->label('Fecha Final')
                        ->default(now()->endOfMonth())
                        ->required(),

                    Select::make('id_vacuna')
                        ->label('Vacuna / Biológico')
                        ->options(fn () => Vacuna::query()->where('estado', true)->pluck('nombre', 'id_vacuna'))
                        ->placeholder('Todas las vacunas'),

                    Select::make('estado_vacuna')
                        ->label('Estado de Vacunación')
                        ->options([
                            'confirmada' => 'Confirmadas / Aplicadas',
                            'pendiente'  => 'Pendientes',
                            'reagendada' => 'Reagendadas',
                            'cancelada'  => 'Canceladas',
                        ])
                        ->placeholder('Todos los estados'),

                    Select::make('id_especie')
                        ->label('Especie')
                        ->options(fn () => Especie::query()->pluck('nombre', 'id_especie'))
                        ->placeholder('Todas las especies'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.vacunaciones.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Reporte de Vacunación Generado')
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

            // 🔔 AUDITORÍA DE REFUERZOS PENDIENTES & CAMPAÑAS RECALL (PORTRAIT)
            Action::make('refuerzos_pendientes')
                ->label('Refuerzos Pendientes')
                ->icon('heroicon-o-bell-alert')
                ->color('danger')
                ->modalHeading('Auditoría de Refuerzos Pendientes y Pacientes en Riesgo')
                ->modalDescription('Consulte los pacientes con esquemas vencidos o por vencer para campañas activas de recordatorio y recall preventivo.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    Select::make('dias_anticipacion')
                        ->label('Ventana de Tiempo')
                        ->options([
                            '7'  => 'Próximos 7 días (Urgente)',
                            '15' => 'Próximos 15 días',
                            '30' => 'Próximos 30 días (Mes actual)',
                            '60' => 'Próximos 60 días (Bimestral)',
                        ])
                        ->default('30')
                        ->required(),

                    Select::make('id_vacuna')
                        ->label('Vacuna Específica')
                        ->options(fn () => Vacuna::query()->where('estado', true)->pluck('nombre', 'id_vacuna'))
                        ->placeholder('Todas las vacunas'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.vacunaciones.pendientes.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Auditoría de Refuerzos Generada')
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
