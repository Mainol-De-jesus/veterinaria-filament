<?php

namespace App\Filament\Resources\Cirugias\Pages;

use App\Filament\Resources\Cirugias\CirugiasResource;
use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewCirugias extends ViewRecord
{
    protected static string $resource = CirugiasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),

            Action::make('facturar')
                ->label('Facturar Cirugía')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->visible(fn () => $this->record->estado === 'finalizada')
                ->url(fn () => FacturaResource::getUrl('create') . '?' . http_build_query([
                    'id_cliente' => $this->record->mascota?->id_cliente ?? '',
                    'id_mascota' => $this->record->id_mascota,
                    'concepto'   => 'Cirugía: ' . $this->record->tipo_cirugia,
                    'precio'     => 0,
                    'cantidad'   => 1,
                ])),
        ];
    }
}
