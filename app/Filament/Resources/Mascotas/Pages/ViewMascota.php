<?php

namespace App\Filament\Resources\Mascotas\Pages;

use App\Filament\Resources\Mascotas\MascotaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMascota extends ViewRecord
{
    protected static string $resource = MascotaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            \Filament\Actions\Action::make('carnet_vacunas')
                ->label('Carnet de Vacunación PDF')
                ->icon('heroicon-o-shield-check')
                ->color('success')
                ->url(fn ($record) => route('mascotas.carnet-vacunas-pdf', $record))
                ->openUrlInNewTab(),
            \Filament\Actions\Action::make('ficha_clinica')
                ->label('Ficha Clínica PDF')
                ->icon('heroicon-o-document-text')
                ->color('info')
                ->url(fn ($record) => route('mascotas.ficha-clinica-pdf', $record))
                ->openUrlInNewTab(),
        ];
    }
}
