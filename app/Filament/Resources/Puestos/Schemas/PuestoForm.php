<?php

namespace App\Filament\Resources\Puestos\Schemas;

use App\Support\FormValidation;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PuestoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormValidation::soloLetras('nombre', 'Nombre del Puesto / Cargo', true, 100, false, 'Ej: Médico Veterinario'),
                Textarea::make('descripcion')
                    ->label('Descripción de funciones')
                    ->maxLength(500)
                    ->rows(3)
                    ->placeholder('Detalles de responsabilidades y perfil del puesto...')
                    ->columnSpanFull(),
                Toggle::make('activo')
                    ->default(true)
                    ->required(),
            ]);
    }
}
