<?php

namespace App\Filament\Resources\Vacunacions\Pages;

use App\Filament\Resources\Vacunacions\VacunacionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVacunacions extends ListRecords
{
    protected static string $resource = VacunacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modal(),
        ];
    }
}
