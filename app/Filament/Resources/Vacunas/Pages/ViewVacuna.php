<?php

namespace App\Filament\Resources\Vacunas\Pages;

use App\Filament\Resources\Vacunas\VacunaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVacuna extends ViewRecord
{
    protected static string $resource = VacunaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
