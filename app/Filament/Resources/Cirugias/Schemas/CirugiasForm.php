<?php

namespace App\Filament\Resources\Cirugias\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CirugiasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Section::make('Paciente y Responsable')
                    ->schema([
                        Select::make('id_mascota')
                            ->relationship('mascota', 'nombre')
                            ->searchable()
                            ->required(),

                        Select::make('id_empleado')
                            ->relationship('empleado', 'nombre')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido}")
                            ->searchable()
                            ->preload()
                            ->label('Cirujano Responsable')
                            ->required(),

                        Select::make('id_hospitalizacion')
                            ->relationship('hospitalizacion', 'id_hospitalizacion')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "Hospitalización #{$record->id_hospitalizacion} - " . ($record->mascota?->nombre ?? 'Mascota') . " (" . ($record->fecha_ingreso ? \Carbon\Carbon::parse($record->fecha_ingreso)->format('d/m/Y') : '') . ")")
                            ->label('Hospitalización asociada')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),

                Section::make('Información Quirúrgica')
                    ->schema([

                        DateTimePicker::make('fecha_cirugia')
                            ->required(),

                        TextInput::make('duracion_minutos')
                            ->numeric()
                            ->suffix('min'),

                        TextInput::make('tipo_cirugia')
                            ->required(),

                        Select::make('estado')
                            ->options([
                                'programada' => 'Programada',
                                'en_proceso' => 'En proceso',
                                'finalizada' => 'Finalizada',
                                'cancelada' => 'Cancelada',
                            ])
                            ->default('programada')
                            ->required(),
                    ]),

                Section::make('Diagnóstico')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('diagnostico_preoperatorio')->rows(3),
                        Textarea::make('diagnostico_postoperatorio')->rows(3),
                    ]),

                Section::make('Anestesia y Medicación')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('anestesia_utilizada'),
                        Textarea::make('medicacion_postoperatoria')->rows(3),
                        Textarea::make('complicaciones')->rows(3),
                    ]),

                Section::make('Costos y Consentimiento')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('costo')
                                ->numeric()
                                ->prefix('$'),

                            Toggle::make('consentimiento_firmado')
                                ->label('Consentimiento firmado'),
                        ]),
                    ]),
            ]);
    }
}
