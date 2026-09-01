<?php

namespace App\Filament\Resources\Empleados\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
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

                TextInput::make('cedula')
                    ->required()
                    ->unique('empleados', 'cedula', ignoreRecord: true)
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
                    ->label('Correo Electrónico')
                    ->email()
                    ->unique('empleados', 'email', ignoreRecord: true),

                DatePicker::make('fecha_ingreso')
                    ->label('Fecha de Ingreso'),

                Toggle::make('activo')
                    ->default(true)
                    ->label('Empleado Activo')
                    ->required(),
            ]);
    }
}
