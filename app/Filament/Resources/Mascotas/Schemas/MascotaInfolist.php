<?php

namespace App\Filament\Resources\Mascotas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MascotaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre')
                    ->label('Nombre'),
                TextEntry::make('cliente.nombre_completo')
                    ->label('Propietario'),
                TextEntry::make('raza.especie.nombre')
                    ->label('Especie'),
                TextEntry::make('raza.nombre')
                    ->label('Raza'),
                TextEntry::make('sexo')
                    ->label('Sexo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'M' => 'info',
                        'H' => 'danger',
                        default => 'gray',
                    }),
                TextEntry::make('color')
                    ->label('Color / Señas')
                    ->placeholder('-'),
                TextEntry::make('fecha_nacimiento')
                    ->label('Fecha de Nacimiento')
                    ->date('d/m/Y')
                    ->placeholder('-'),
                TextEntry::make('peso')
                    ->label('Peso')
                    ->numeric(2)
                    ->suffix(' kg')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
