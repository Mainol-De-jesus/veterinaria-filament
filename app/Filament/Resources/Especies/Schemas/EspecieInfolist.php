<?php

namespace App\Filament\Resources\Especies\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EspecieInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
