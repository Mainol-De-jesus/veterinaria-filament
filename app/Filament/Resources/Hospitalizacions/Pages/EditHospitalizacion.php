<?php

namespace App\Filament\Resources\Hospitalizacions\Pages;

use App\Filament\Resources\Hospitalizacions\HospitalizacionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditHospitalizacion extends EditRecord
{
    protected static string $resource = HospitalizacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
