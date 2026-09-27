<?php

namespace App\Filament\Resources\Consultas\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ConsultaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            /*
            |---------------------------------------------------------
            | INFORMACIÓN DE LA CONSULTA
            |---------------------------------------------------------
            */
            Section::make('Información de la consulta')
                ->columns(3)
                ->schema([

                    Select::make('id_cita')
                        ->label('Cita Asociada (Opcional)')
                        ->relationship('cita', 'id_cita')
                        ->getOptionLabelFromRecordUsing(fn ($record) => "Cita #{$record->id_cita} - " . ($record->mascota?->nombre ?? 'Mascota') . " (" . ($record->fecha_hora ? \Carbon\Carbon::parse($record->fecha_hora)->format('d/m/Y H:i') : '') . ")")
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->live()
                        ->afterStateUpdated(function ($state, $set) {
                            if ($state) {
                                $cita = \App\Models\Cita::find($state);
                                if ($cita) {
                                    $set('id_mascota', $cita->id_mascota);
                                    if ($cita->id_empleado) {
                                        $set('id_empleado', $cita->id_empleado);
                                    }
                                }
                            }
                        }),

                    Select::make('id_mascota')
                        ->label('Mascota')
                        ->relationship('mascota', 'nombre')
                        ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} - " . ($record->cliente?->nombre ?? '') . " " . ($record->cliente?->apellido ?? ''))
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('id_empleado')
                        ->label('Veterinario')
                        ->relationship('veterinario', 'nombre')
                        ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido}")
                        ->searchable()
                        ->preload()
                        ->required(),
                ]),

            /*
            |---------------------------------------------------------
            | SIGNOS VITALES (CONTROLADOS PARA NO ROMPER MYSQL)
            |---------------------------------------------------------
            */
            Section::make('Signos vitales')
                ->columns(4)
                ->schema([
                    \App\Support\FormValidation::peso('peso', 'Peso', false, 999.00),

                    \App\Support\FormValidation::temperatura('temperatura', 'Temperatura', false),

                    \App\Support\FormValidation::frecuencia('frecuencia_cardiaca', 'Frec. cardíaca', 'lpm', false, 999),

                    \App\Support\FormValidation::frecuencia('frecuencia_respiratoria', 'Frec. respiratoria', 'rpm', false, 999),
                ]),

            /*
            |---------------------------------------------------------
            | EVALUACIÓN CLÍNICA
            |---------------------------------------------------------
            */
            Section::make('Evaluación clínica')
                ->columns(2)
                ->schema([

                    Textarea::make('anamnesis')
                        ->label('Anamnesis')
                        ->maxLength(2000)
                        ->rows(4)
                        ->columnSpanFull(),

                    Textarea::make('examen_fisico')
                        ->label('Examen físico')
                        ->maxLength(2000)
                        ->rows(4)
                        ->columnSpanFull(),

                    Textarea::make('diagnostico_presuntivo')
                        ->label('Diagnóstico presuntivo')
                        ->maxLength(2000)
                        ->rows(3),

                    Textarea::make('diagnostico_definitivo')
                        ->label('Diagnóstico definitivo')
                        ->maxLength(2000)
                        ->rows(3),

                    Textarea::make('tratamiento')
                        ->label('Tratamiento')
                        ->maxLength(2000)
                        ->rows(4)
                        ->columnSpanFull(),

                    Textarea::make('observaciones')
                        ->label('Observaciones')
                        ->maxLength(2000)
                        ->rows(3)
                        ->columnSpanFull(),
                ]),

            /*
            |---------------------------------------------------------
            | ESTADO DE LA CONSULTA
            |---------------------------------------------------------
            */
            Section::make('Estado')
                ->schema([

                    Select::make('estado')
                        ->label('Estado')
                        ->options([
                            'abierta' => 'Abierta',
                            'cerrada' => 'Cerrada',
                        ])
                        ->default('abierta')
                        ->required(),
                ]),
        ]);
    }
}

