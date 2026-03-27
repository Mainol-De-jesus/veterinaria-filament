<?php

namespace App\Filament\Resources\Vacunacions\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class VacunacionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            TextEntry::make('mascota.nombre')->label('Mascota'),
            TextEntry::make('vacuna.nombre')->label('Vacuna'),
            TextEntry::make('fecha_aplicacion')->date('d/m/Y'),
            TextEntry::make('proxima_fecha')->date('d/m/Y'),
            TextEntry::make('estado')->label('Estado'),
            TextEntry::make('observaciones')->columnSpanFull(),
        ]);
    }
}
