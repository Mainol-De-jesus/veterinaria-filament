<?php

namespace App\Filament\Resources\Clientes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ClienteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('cedula')
                    ->required()
                    ->unique('clientes', 'cedula', ignoreRecord: true)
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
                    ->unique('clientes', 'email', ignoreRecord: true),

                Textarea::make('direccion')
                    ->label('Dirección')
                    ->columnSpanFull(),
            ]);
    }
}
