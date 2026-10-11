<?php

namespace App\Filament\Resources\Citas\Pages;

use App\Filament\Resources\Citas\CitaResource;
use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewCita extends ViewRecord
{
    protected static string $resource = CitaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),

            Action::make('facturar')
                ->label('Facturar Cita')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->url(fn () => FacturaResource::getUrl('create') . '?' . http_build_query([
                    'id_cliente' => $this->record->mascota?->id_cliente ?? '',
                    'id_mascota' => $this->record->id_mascota,
                    'concepto'   => 'Consulta: ' . ($this->record->motivo ?? 'Cita #' . $this->record->id_cita),
                    'precio'     => 0,
                    'cantidad'   => 1,
                ])),
        ];
    }
}
