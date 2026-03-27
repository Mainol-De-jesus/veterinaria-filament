<?php

namespace App\Filament\Resources\Vacunacions\Pages;

use App\Filament\Resources\Vacunacions\VacunacionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVacunacion extends ViewRecord
{
    protected static string $resource = VacunacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
