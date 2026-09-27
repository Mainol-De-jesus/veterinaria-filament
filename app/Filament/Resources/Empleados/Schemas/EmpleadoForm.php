<?php

namespace App\Filament\Resources\Empleados\Schemas;

use App\Support\FormValidation;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmpleadoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_puesto')
                    ->relationship('puesto', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Puesto / Cargo'),

                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->label('Usuario de Sistema Vinculado'),

                FormValidation::cedula('cedula', 'Cédula / ID', 'empleados', 'cedula', true),

                FormValidation::soloLetras('nombre', 'Nombre', true, 100, false, 'Ej: Manuel Alejandro'),

                FormValidation::soloLetras('apellido', 'Apellido', true, 100, false, 'Ej: Gómez Peralta'),

                FormValidation::telefono('telefono', 'Teléfono', false, '8095551234'),

                TextInput::make('email')
                    ->label('Correo Electrónico')
                    ->email()
                    ->maxLength(100)
                    ->unique('empleados', 'email', ignoreRecord: true)
                    ->placeholder('empleado@veterinaria.com'),

                DatePicker::make('fecha_ingreso')
                    ->label('Fecha de Ingreso'),

                Toggle::make('activo')
                    ->default(true)
                    ->label('Empleado Activo')
                    ->required(),
            ]);
    }
}
