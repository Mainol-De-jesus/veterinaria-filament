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
                    ->label('Propietario')
                    ->createOptionForm([
                        TextInput::make('cedula')
                            ->required()
                            ->unique('clientes', 'cedula')
                            ->label('Cédula / ID'),
                        TextInput::make('nombre')
                            ->required()
                            ->label('Nombre'),
                        TextInput::make('apellido')
                            ->required()
                            ->label('Apellido'),
                        TextInput::make('telefono')
                            ->tel()
                            ->label('Teléfono'),
                        TextInput::make('email')
                            ->email()
                            ->unique('clientes', 'email')
                            ->label('Correo Electrónico'),
                    ]),

                Select::make('id_especie_filter')
                    ->label('Filtrar por Especie')
                    ->options(\App\Models\Especie::pluck('nombre', 'id_especie'))
                    ->searchable()
                    ->preload()
                    ->live()
                    ->dehydrated(false)
                    ->afterStateUpdated(fn ($set) => $set('id_raza', null)),

                Select::make('id_raza')
                    ->label('Raza')
                    ->relationship('raza', 'nombre', function ($query, $get) {
                        $especieId = $get('id_especie_filter');
                        if ($especieId) {
                            $query->where('id_especie', $especieId);
                        }
                        return $query;
                    })
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} (" . ($record->especie?->nombre ?? 'N/A') . ")")
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        Select::make('id_especie')
                            ->relationship('especie', 'nombre')
                            ->required()
                            ->label('Especie'),
                        TextInput::make('nombre')
                            ->required()
                            ->label('Nombre de la Raza'),
                    ]),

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
