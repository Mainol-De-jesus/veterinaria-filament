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
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} - " . ($record->cliente?->nombre ?? '') . " " . ($record->cliente?->apellido ?? ''))
                ->searchable()
                ->preload()
                ->required()
                ->live(),

            Forms\Components\Select::make('id_vacuna')
                ->label('Vacuna')
                ->relationship('vacuna', 'nombre', function ($query, Get $get) {
                    $mascotaId = $get('id_mascota');
                    $query->where('estado', true);
                    if ($mascotaId) {
                        $mascota = \App\Models\Mascota::with('raza')->find($mascotaId);
                        if ($mascota && $mascota->raza && $mascota->raza->id_especie) {
                            $query->where('id_especie', $mascota->raza->id_especie);
                        }
                    }
                    return $query;
                })
                ->searchable()
                ->preload()
                ->required()
                ->live()
                ->afterStateUpdated(function (Set $set, Get $get, $state) {
                    $vacuna = Vacuna::find($state);

                    $fechaBase = $get('fecha_aplicacion') ?? now()->toDateString();
                    if ($vacuna && $vacuna->intervalo_refuerzo_dias) {
                        $set(
                            'proxima_fecha',
                            Carbon::parse($fechaBase)
                                ->addDays($vacuna->intervalo_refuerzo_dias)
                                ->format('Y-m-d')
                        );
                    }
                }),

            Forms\Components\DatePicker::make('fecha_aplicacion')
                ->default(now())
                ->required()
                ->live()
                ->afterStateUpdated(function (Set $set, Get $get, $state) {
                    $vacuna = Vacuna::find($get('id_vacuna'));

                    if ($vacuna && $vacuna->intervalo_refuerzo_dias && $state) {
                        $set(
                            'proxima_fecha',
                            Carbon::parse($state)
                                ->addDays($vacuna->intervalo_refuerzo_dias)
                                ->format('Y-m-d')
                        );
                    }
                }),

            Forms\Components\DatePicker::make('proxima_fecha')
                ->label('Próxima dosis (Refuerzo)'),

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