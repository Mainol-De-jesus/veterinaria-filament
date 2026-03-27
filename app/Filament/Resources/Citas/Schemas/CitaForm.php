<?php

namespace App\Filament\Resources\Citas\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class CitaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Select::make('id_mascota')
                ->relationship('mascota', 'nombre')
                ->searchable()
                ->preload()
                ->required()
                ->label('Mascota'),

            Select::make('id_empleado')
                ->relationship('empleado', 'nombre')
                ->searchable()
                ->preload()
                ->required()
                ->label('Veterinario'),

            DateTimePicker::make('fecha_hora')
                ->seconds(false)
                ->required()
                ->label('Fecha y hora'),

            Select::make('motivo')
                ->label('Motivo de la cita')
                ->options([
                    'consulta_general'        => 'Consulta general',
                    'vacunacion'              => 'Vacunación',
                    'desparasitacion'         => 'Desparasitación',
                    'cirugia'                 => 'Cirugía',
                    'control_postoperatorio'  => 'Control postoperatorio',
                    'esterilizacion'          => 'Esterilización',
                    'emergencia'              => 'Emergencia',
                    'analisis_laboratorio'    => 'Análisis de laboratorio',
                    'radiografia'             => 'Radiografía',
                    'ultrasonido'             => 'Ultrasonido',
                    'hospitalizacion'         => 'Hospitalización',
                    'control_prenatal'        => 'Control prenatal',
                    'tratamiento_cronico'     => 'Tratamiento crónico',
                    'limpieza_dental'         => 'Limpieza dental',
                    'control_peso'            => 'Control de peso',
                    'otro'                    => 'Otro',
                ])
                ->searchable()
                ->required(),
        ]);
    }
}
