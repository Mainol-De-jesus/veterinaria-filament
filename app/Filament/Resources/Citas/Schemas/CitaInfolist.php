<?php

namespace App\Filament\Resources\Citas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CitaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            TextEntry::make('mascota.nombre')->label('Mascota'),
            TextEntry::make('empleado.nombre')->label('Veterinario'),
            TextEntry::make('fecha_hora')->dateTime()->label('Fecha'),
            TextEntry::make('motivo')->placeholder('-'),
            TextEntry::make('estado')->badge(),

            TextEntry::make('created_at')->dateTime()->label('Creada'),
            TextEntry::make('updated_at')->dateTime()->label('Actualizada'),
        ]);
    }
}
