<?php

namespace App\Filament\Resources\Vacunacions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use App\Models\Vacuna;
use Carbon\Carbon;
use Filament\Schemas\Components\Grid as ComponentsGrid;

class VacunacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Forms\Components\Select::make('id_mascota')
                ->relationship('mascota', 'nombre')
                ->searchable()
                ->required()
                ->live(),

            Forms\Components\Select::make('id_vacuna')
                ->label('Vacuna')
                ->options(Vacuna::where('estado', true)->pluck('nombre', 'id_vacuna'))
                ->searchable()
                ->required()
                ->live()
                ->afterStateUpdated(function (Set $set, Get $get, $state) {
                    $vacuna = Vacuna::find($state);

                    if ($vacuna && $get('fecha_aplicacion')) {
                        $set(
                            'proxima_fecha',
                            Carbon::parse($get('fecha_aplicacion'))
                                ->addDays($vacuna->intervalo_refuerzo_dias)
                                ->format('Y-m-d')
                        );
                    }
                }),

            Forms\Components\DatePicker::make('fecha_aplicacion')
                ->required()
                ->live()
                ->afterStateUpdated(function (Set $set, Get $get, $state) {
                    $vacuna = Vacuna::find($get('id_vacuna'));

                    if ($vacuna) {
                        $set(
                            'proxima_fecha',
                            Carbon::parse($state)
                                ->addDays($vacuna->intervalo_refuerzo_dias)
                                ->format('Y-m-d')
                        );
                    }
                }),

            Forms\Components\DatePicker::make('proxima_fecha')
                ->disabled()
                ->dehydrated()
                ->label('Próxima dosis'),

            ComponentsGrid::make(2)->schema([
                TextInput::make('peso')
                    ->numeric()
                    ->suffix('kg'),

                TextInput::make('temperatura')
                    ->numeric()
                    ->suffix('°C'),
            ]),


            Forms\Components\Textarea::make('observaciones')
                ->columnSpanFull(),

            Forms\Components\Toggle::make('confirmado')
                ->label('Asistencia confirmada'),
        ]);
    }
}