<?php

namespace App\Filament\Resources\Vacunas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class VacunaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2) // 👈 Layout en 2 columnas
            ->components([

                TextInput::make('nombre')
                    ->label('Nombre de la vacuna')
                    ->required()
                    ->maxLength(100)
                    ->placeholder('Ej: Séxtuple Canina, Triple Felina'),

                Select::make('id_especie')
                    ->relationship('especie', 'nombre')
                    ->label('Especie')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('dosis')
                    ->numeric()
                    ->step(0.01)
                    ->minValue(0.01)
                    ->maxValue(100.00)
                    ->label('Dosis')
                    ->required(),

                Select::make('unidad_medida')
                    ->label('Unidad')
                    ->options([
                        'ml'  => 'Mililitros (ml)',
                        'mg'  => 'Miligramos (mg)',
                        'g'   => 'Gramos (g)',
                        'ui'  => 'Unidades Internacionales (UI)',
                        'mcg' => 'Microgramos (mcg)',
                    ])
                    ->default('ml')
                    ->required(),

                TextInput::make('edad_recomendada')
                    ->integer()
                    ->minValue(0)
                    ->maxValue(3650)
                    ->label('Edad recomendada (días)')
                    ->nullable(),

                TextInput::make('intervalo_refuerzo_dias')
                    ->integer()
                    ->minValue(0)
                    ->maxValue(3650)
                    ->label('Intervalo refuerzo (días)')
                    ->nullable(),

                Toggle::make('estado')
                    ->label('Activa')
                    ->default(true)
                    ->inline(false),

                Textarea::make('descripcion')
                    ->maxLength(1000)
                    ->columnSpanFull()
                    ->label('Descripción'),
            ]);
    }
}
