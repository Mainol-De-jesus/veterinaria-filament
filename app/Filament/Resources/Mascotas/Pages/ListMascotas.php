<?php

namespace App\Filament\Resources\Mascotas\Pages;

use App\Filament\Resources\Mascotas\MascotaResource;
use App\Models\Especie;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListMascotas extends ListRecords
{
    protected static string $resource = MascotaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modal(),

            // 📋 PADRÓN Y CENSO POBLACIONAL DE PACIENTES (LANDSCAPE)
            Action::make('censo_pacientes')
                ->label('Censo de Pacientes')
                ->icon('heroicon-o-user-group')
                ->color('info')
                ->modalHeading('Padrón y Censo Poblacional de Pacientes')
                ->modalDescription('Filtre el registro poblacional de pacientes por fecha de registro, especie y sexo para generar el censo oficial en PDF.')
                ->modalSubmitActionLabel('Generar PDF')
                ->form([
                    DatePicker::make('fecha_inicio')
                        ->label('Fecha de Registro Inicial')
                        ->placeholder('Desde el inicio de los registros'),

                    DatePicker::make('fecha_fin')
                        ->label('Fecha de Registro Final')
                        ->default(now()),

                    Select::make('id_especie')
                        ->label('Especie')
                        ->options(fn () => Especie::pluck('nombre', 'id_especie'))
                        ->placeholder('Todas las especies')
                        ->searchable(),

                    Select::make('sexo')
                        ->label('Sexo')
                        ->options([
                            'M' => 'Solo Machos',
                            'H' => 'Solo Hembras',
                        ])
                        ->placeholder('Ambos sexos'),
                ])
                ->action(function (array $data, $livewire) {
                    $url = route('reportes.pacientes.censo.pdf', array_filter($data), false);
                    $livewire->js("
                        const w = window.open('{$url}', '_blank');
                        if (!w || w.closed || typeof w.closed === 'undefined') {
                            window.location.href = '{$url}';
                        }
                    ");
                    Notification::make()
                        ->title('Censo Poblacional Generado')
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
