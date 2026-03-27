<?php

namespace App\Filament\Resources\Vacunacions\Pages;

use App\Filament\Resources\Vacunacions\VacunacionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditVacunacion extends EditRecord
{
    protected static string $resource = VacunacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
