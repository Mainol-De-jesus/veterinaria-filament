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
                Select::make('id_cliente')
                    ->relationship('cliente', 'nombre')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido} (Cédula: {$record->cedula})")
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Propietario'),

                Select::make('id_raza')
                    ->relationship('raza', 'nombre')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} (" . ($record->especie?->nombre ?? 'N/A') . ")")
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Raza'),

                TextInput::make('nombre')
                    ->required()
                    ->label('Nombre de la Mascota'),

                Select::make('sexo')
                    ->options([
                        'M' => 'Macho (M)',
                        'H' => 'Hembra (H)',
                    ])
                    ->required()
                    ->label('Sexo'),

                TextInput::make('color')
                    ->label('Color / Señas'),

                DatePicker::make('fecha_nacimiento')
                    ->label('Fecha de Nacimiento'),

                TextInput::make('peso')
                    ->numeric()
                    ->step(0.01)
                    ->suffix('kg')
                    ->label('Peso Actual'),
            ]);
    }
}
