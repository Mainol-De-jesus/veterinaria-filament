<?php

namespace App\Filament\Resources\Hospitalizacions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;

class HospitalizacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2) // 👈 Layout principal en 2 columnas
            ->components([

                /*
                |--------------------------------------------------------------------------
                | COLUMNA IZQUIERDA
                |--------------------------------------------------------------------------
                */

                Section::make('Paciente y Responsable')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('id_mascota')
                            ->relationship('mascota', 'nombre')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} - " . ($record->cliente?->nombre ?? '') . " " . ($record->cliente?->apellido ?? ''))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $mascota = \App\Models\Mascota::find($state);
                                    if ($mascota && $mascota->id_cliente) {
                                        $set('id_cliente', $mascota->id_cliente);
                                    }
                                }
                            }),

                        Select::make('id_cliente')
                            ->relationship('cliente', 'nombre')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido} (Cédula: {$record->cedula})")
                            ->label('Propietario Responsable')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('id_empleado')
                            ->relationship('empleado', 'nombre')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido}")
                            ->label('Veterinario Responsable')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),

                Section::make('Estado e Ingreso')
                    ->columnSpan(1)
                    ->schema([

                        Grid::make(2)->schema([

                            DateTimePicker::make('fecha_ingreso')
                                ->required()
                                ->seconds(false),

                            DateTimePicker::make('fecha_alta')
                                ->seconds(false),

                        ]),

                        Select::make('estado')
                            ->options([
                                'activa' => 'Activa',
                                'alta' => 'Alta',
                                'cancelada' => 'Cancelada',
                            ])
                            ->default('activa')
                            ->required(),

                        Select::make('tipo')
                            ->options([
                                'observacion' => 'Observación',
                                'postquirurgica' => 'Postquirúrgica',
                                'cuidados_intensivos' => 'Cuidados Intensivos',
                            ])
                            ->required(),
                    ]),

                /*
                |--------------------------------------------------------------------------
                | COLUMNA COMPLETA
                |--------------------------------------------------------------------------
                */

                Section::make('Motivo y Evolución Clínica')
                    ->columnSpanFull()
                    ->schema([

                        Textarea::make('motivo_ingreso')
                            ->required()
                            ->maxLength(2000)
                            ->rows(3),

                        Grid::make(2)->schema([

                            Textarea::make('diagnostico')
                                ->maxLength(2000)
                                ->rows(3),

                            Textarea::make('tratamiento')
                                ->maxLength(2000)
                                ->rows(3),
                        ]),
                    ]),

                Section::make('Signos Vitales y Ubicación')
                    ->columnSpanFull()
                    ->schema([

                        Grid::make(4)->schema([

                            \App\Support\FormValidation::peso('peso_ingreso', 'Peso al ingresar', false, 999.00),

                            \App\Support\FormValidation::temperatura('temperatura_ingreso', 'Temp. al ingresar', false),

                            TextInput::make('sala')
                                ->label('Sala')
                                ->maxLength(50)
                                ->placeholder('Ej: Sala General, UCI'),

                            TextInput::make('jaula')
                                ->label('Jaula')
                                ->maxLength(50)
                                ->placeholder('Ej: Jaula 04, Box B'),
                        ]),
                    ]),

                Section::make('Costos y Autorización')
                    ->columnSpanFull()
                    ->schema([

                        Grid::make(3)->schema([

                            \App\Support\FormValidation::moneda('costo_estimado', 'Costo Estimado', false, 0.00, 999999.99),

                            \App\Support\FormValidation::moneda('costo_final', 'Costo Final', false, 0.00, 999999.99),

                            Toggle::make('autorizacion_firmada')
                                ->label('Autorización Firmada'),
                        ]),
                    ]),

                Section::make('Observaciones Generales')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('observaciones')
                            ->maxLength(2000)
                            ->rows(3),
                    ]),
            ]);
    }
}