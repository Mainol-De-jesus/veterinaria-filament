<?php

namespace App\Filament\Resources\Hospitalizacions\Pages;

use App\Filament\Resources\Hospitalizacions\HospitalizacionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewHospitalizacion extends ViewRecord
{
    protected static string $resource = HospitalizacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
