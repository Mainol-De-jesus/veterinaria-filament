<?php

namespace App\Filament\Resources\Hospitalizacions\Pages;

use App\Filament\Resources\Hospitalizacions\HospitalizacionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHospitalizacions extends ListRecords
{
    protected static string $resource = HospitalizacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modal(),
        ];
    }
}
