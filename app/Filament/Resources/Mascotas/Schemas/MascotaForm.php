<?php

namespace App\Filament\Resources\Mascotas\Schemas;

use App\Support\FormValidation;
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
                        FormValidation::cedula('cedula', 'Cédula / ID', 'clientes', 'cedula', true),
                        FormValidation::soloLetras('nombre', 'Nombre', true, 100, false, 'Ej: Carlos Andrés'),
                        FormValidation::soloLetras('apellido', 'Apellido', true, 100, false, 'Ej: Gómez Peralta'),
                        FormValidation::telefono('telefono', 'Teléfono', false, '8095551234'),
                        TextInput::make('email')
                            ->email()
                            ->maxLength(100)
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
                        FormValidation::soloLetras('nombre', 'Nombre de la Raza', true, 100, false, 'Ej: Labrador Retriever'),
                    ]),

                FormValidation::soloLetras('nombre', 'Nombre de la Mascota', true, 60, false, 'Ej: Max'),

                Select::make('sexo')
                    ->options([
                        'M' => 'Macho (M)',
                        'H' => 'Hembra (H)',
                    ])
                    ->required()
                    ->label('Sexo'),

                TextInput::make('color')
                    ->label('Color / Señas')
                    ->maxLength(100)
                    ->regex('/^[\p{L}\s\,\-]+$/u')
                    ->validationMessages([
                        'regex' => 'Solo se permiten letras, espacios, comas o guiones.',
                        'max'   => 'El color o señas no pueden exceder los 100 caracteres.',
                    ])
                    ->placeholder('Ej: Blanco con manchas cafés'),

                DatePicker::make('fecha_nacimiento')
                    ->label('Fecha de Nacimiento'),

                FormValidation::peso('peso', 'Peso Actual', false, 500.00),
            ]);
    }
}
