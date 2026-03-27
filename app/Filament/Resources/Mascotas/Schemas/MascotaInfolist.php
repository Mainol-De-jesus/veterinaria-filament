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
                TextEntry::make('id_cliente')
                    ->numeric(),
                TextEntry::make('id_raza')
                    ->numeric(),
                TextEntry::make('nombre'),
                TextEntry::make('sexo')
                    ->badge(),
                TextEntry::make('color')
                    ->placeholder('-'),
                TextEntry::make('fecha_nacimiento')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('peso')
                    ->numeric()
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
