<?php

namespace App\Filament\Resources\Clientes\Schemas;

use App\Support\FormValidation;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClienteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormValidation::cedula('cedula', 'Cédula / ID', 'clientes', 'cedula', true),

                FormValidation::soloLetras('nombre', 'Nombre', true, 100, false, 'Ej: Carlos Andrés'),

                FormValidation::soloLetras('apellido', 'Apellido', true, 100, false, 'Ej: Gómez Peralta'),

                FormValidation::telefono('telefono', 'Teléfono', false, '8095551234'),

                TextInput::make('email')
                    ->label('Correo Electrónico')
                    ->email()
                    ->maxLength(100)
                    ->unique('clientes', 'email', ignoreRecord: true)
                    ->placeholder('cliente@ejemplo.com'),

                Textarea::make('direccion')
                    ->label('Dirección')
                    ->maxLength(255)
                    ->rows(3)
                    ->placeholder('Calle, número, sector o referencia de ubicación...')
                    ->columnSpanFull(),
            ]);
    }
}
