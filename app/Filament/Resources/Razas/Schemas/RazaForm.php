<?php

namespace App\Filament\Resources\Razas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RazaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_especie')
                    ->relationship('especie', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Especie')
                    ->createOptionForm([
                        TextInput::make('nombre')
                            ->required()
                            ->label('Nombre de la Especie (Ej: Canino, Felino, Ave)'),
                    ]),

                TextInput::make('nombre')
                    ->required()
                    ->label('Nombre de la Raza'),
            ]);
    }
}
