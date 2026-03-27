<?php

namespace App\Filament\Resources\Cirugias\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;

class CirugiasInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Información General')
                ->schema([
                    TextEntry::make('mascota.nombre')->label('Mascota'),
                    TextEntry::make('empleado.nombre')->label('Cirujano'),
                    TextEntry::make('tipo_cirugia'),
                    TextEntry::make('fecha_cirugia')->dateTime(),
                    TextEntry::make('estado')->badge(),
                ]),

            Section::make('Diagnóstico')
                ->schema([
                    TextEntry::make('diagnostico_preoperatorio'),
                    TextEntry::make('diagnostico_postoperatorio'),
                ]),

            Section::make('Detalles Clínicos')
                ->schema([
                    TextEntry::make('anestesia_utilizada'),
                    TextEntry::make('medicacion_postoperatoria'),
                    TextEntry::make('complicaciones'),
                    IconEntry::make('consentimiento_firmado')->boolean(),
                ]),
        ]);
    }
}