<?php

namespace App\Filament\Resources\Vacunas\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VacunaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('descripcion')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('especie'),
                TextEntry::make('dosis')
                    ->placeholder('-'),
                TextEntry::make('edad_recomendada')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('intervalo_refuerzo_dias')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('estado')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
