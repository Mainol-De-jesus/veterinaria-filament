<?php

namespace App\Filament\Resources\Mascotas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MascotaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_cliente')
                    ->required()
                    ->numeric(),
                TextInput::make('id_raza')
                    ->required()
                    ->numeric(),
                TextInput::make('nombre')
                    ->required(),
                Select::make('sexo')
                    ->options(['M' => 'M', 'H' => 'H'])
                    ->required(),
                TextInput::make('color'),
                DatePicker::make('fecha_nacimiento'),
                TextInput::make('peso')
                    ->numeric(),
            ]);
    }
}
