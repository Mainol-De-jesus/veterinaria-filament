<?php

namespace App\Filament\Resources\Hospitalizacions\Pages;

use App\Filament\Resources\Hospitalizacions\HospitalizacionResource;
use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Carbon;

class ViewHospitalizacion extends ViewRecord
{
    protected static string $resource = HospitalizacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),

            Action::make('facturar')
                ->label('Facturar Hospitalización')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->visible(fn () => $this->record->estado === 'alta')
                ->url(function () {
                    $inicio = Carbon::parse($this->record->fecha_ingreso);
                    $fin = $this->record->fecha_alta ? Carbon::parse($this->record->fecha_alta) : now();
                    $dias = max(1, $inicio->diffInDays($fin));
                    $jaula = $this->record->sala ?? 'N/A';
                    $concepto = "Hospitalización - Jaula #{$jaula} ({$dias} días)";
                    return FacturaResource::getUrl('create') . '?' . http_build_query([
                        'id_cliente' => $this->record->mascota?->id_cliente ?? '',
                        'id_mascota' => $this->record->id_mascota,
                        'concepto'   => $concepto,
                        'precio'     => 0,
                        'cantidad'   => $dias,
                    ]);
                }),
        ];
    }
}
