<?php

namespace App\Filament\Resources\Clientes\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Actions;

class CitasRelationManager extends RelationManager
{
    protected static string $relationship = 'citas';
    protected static ?string $title = 'Citas de mascotas';
    protected static ?string $modelLabel = 'Cita';
    protected static ?string $pluralModelLabel = 'Citas';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('id_mascota')
                ->relationship('mascota', 'nombre', fn ($query, $livewire) => 
                    $query->where('id_cliente', $livewire->getOwnerRecord()->id_cliente)
                )
                ->required()
                ->label('Mascota'),

            Forms\Components\Select::make('id_empleado')
                ->relationship('empleado', 'nombre')
                ->searchable()
                ->preload()
                ->required()
                ->label('Veterinario'),

            Forms\Components\DateTimePicker::make('fecha_hora')
                ->seconds(false)
                ->required()
                ->label('Fecha y hora'),

            Forms\Components\Select::make('motivo')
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
                ->required()
                ->label('Motivo de la cita'),

            Forms\Components\Select::make('estado')
                ->options([
                    'pendiente' => 'Pendiente',
                    'confirmada' => 'Confirmada',
                    'cancelada' => 'Cancelada',
                    'atendida' => 'Atendida',
                ])
                ->required()
                ->default('pendiente')
                ->label('Estado'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mascota.nombre')
                    ->sortable()
                    ->label('Mascota'),
                Tables\Columns\TextColumn::make('empleado.nombre')
                    ->sortable()
                    ->label('Veterinario'),
                Tables\Columns\TextColumn::make('fecha_hora')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Fecha y Hora'),
                Tables\Columns\TextColumn::make('motivo')
                    ->badge()
                    ->label('Motivo'),
                Tables\Columns\TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match (strtolower($state)) {
                        'pendiente' => 'warning',
                        'confirmada' => 'success',
                        'cancelada' => 'danger',
                        'atendida' => 'gray',
                        default => 'gray',
                    })
                    ->label('Estado'),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }
}
