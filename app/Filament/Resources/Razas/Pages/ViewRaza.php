<?php

namespace App\Filament\Resources\Razas\Pages;

use App\Filament\Resources\Razas\RazaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRaza extends ViewRecord
{
    protected static string $resource = RazaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
