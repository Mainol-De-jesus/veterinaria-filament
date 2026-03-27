<?php

namespace App\Filament\Resources\Razas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RazaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_especie')
                    ->required()
                    ->numeric(),
                TextInput::make('nombre')
                    ->required(),
            ]);
    }
}
