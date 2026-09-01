<?php

namespace App\Filament\Resources\Vacunacions\Pages;

use App\Filament\Resources\Vacunacions\VacunacionResource;
use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewVacunacion extends ViewRecord
{
    protected static string $resource = VacunacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),

            Action::make('facturar')
                ->label('Facturar Vacunación')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->visible(fn () => $this->record->confirmado)
                ->url(fn () => FacturaResource::getUrl('create') . '?' . http_build_query([
                    'id_cliente' => $this->record->mascota?->id_cliente ?? '',
                    'id_mascota' => $this->record->id_mascota,
                    'concepto'   => 'Vacunación: ' . ($this->record->vacuna?->nombre ?? 'Vacuna #' . $this->record->id_vacunacion),
                    'precio'     => 0,
                    'cantidad'   => 1,
                ])),
        ];
    }
}
