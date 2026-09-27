<?php

namespace App\Filament\Resources\Razas\Schemas;

use App\Support\FormValidation;
use Filament\Forms\Components\Select;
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
                        FormValidation::soloLetras('nombre', 'Nombre de la Especie', true, 100, false, 'Ej: Canino, Felino, Ave'),
                    ]),

                FormValidation::soloLetras('nombre', 'Nombre de la Raza', true, 100, false, 'Ej: Pastor Alemán, Siamés'),
            ]);
    }
}
