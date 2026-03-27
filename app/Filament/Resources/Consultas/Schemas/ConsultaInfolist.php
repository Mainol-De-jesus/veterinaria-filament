<?php

namespace App\Filament\Resources\Consultas\Schemas;

use App\Models\Consulta;
use Filament\Schemas\Components\Section; // ← IMPORT CORRECTO
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ConsultaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Información de la consulta')
                ->columns(3)
                ->schema([
                    TextEntry::make('id_consulta')->label('ID'),

                    TextEntry::make('mascota.nombre')->label('Mascota'),

                    TextEntry::make('veterinario.nombre')->label('Veterinario'),

                    TextEntry::make('cita.id_cita')->label('Cita asociada'),

                    TextEntry::make('estado')
                        ->badge()
                        ->color(fn ($state) => match ($state) {
                            'abierta' => 'warning',
                            'cerrada' => 'success',
                            default => 'gray',
                        }),
                ]),

            Section::make('Signos vitales')
                ->columns(4)
                ->schema([
                    TextEntry::make('peso')->suffix(' kg')->placeholder('-'),
                    TextEntry::make('temperatura')->suffix(' °C')->placeholder('-'),
                    TextEntry::make('frecuencia_cardiaca')->suffix(' lpm')->placeholder('-'),
                    TextEntry::make('frecuencia_respiratoria')->suffix(' rpm')->placeholder('-'),
                ]),

            Section::make('Evaluación clínica')
                ->columns(2)
                ->schema([
                    TextEntry::make('anamnesis')->label('Anamnesis')->placeholder('-')->columnSpanFull(),
                    TextEntry::make('examen_fisico')->label('Examen físico')->placeholder('-')->columnSpanFull(),
                    TextEntry::make('diagnostico_presuntivo')->label('Diagnóstico presuntivo')->placeholder('-')->columnSpanFull(),
                    TextEntry::make('diagnostico_definitivo')->label('Diagnóstico definitivo')->placeholder('-')->columnSpanFull(),
                    TextEntry::make('tratamiento')->placeholder('-')->columnSpanFull(),
                    TextEntry::make('observaciones')->placeholder('-')->columnSpanFull(),
                ]),

            Section::make('Auditoría')
                ->columns(3)
                ->schema([
                    TextEntry::make('creador.name')->label('Creado por')->placeholder('-'),

                    TextEntry::make('created_at')
                        ->label('Fecha de creación')
                        ->dateTime('d/m/Y H:i')
                        ->placeholder('-'),

                    TextEntry::make('updated_at')
                        ->label('Última actualización')
                        ->dateTime('d/m/Y H:i')
                        ->placeholder('-'),

                    TextEntry::make('deleted_at')
                        ->label('Eliminado en')
                        ->dateTime('d/m/Y H:i')
                        ->visible(fn (Consulta $record): bool => $record->trashed()),
                ]),
        ]);
    }
}
