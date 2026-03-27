<?php

namespace App\Filament\Resources\Consultas\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Actions;

class EvolucionesRelationManager extends RelationManager
{
    protected static string $relationship = 'evoluciones';
    protected static ?string $title = 'Evolución clínica';

    public function form(Schema $schema): Schema
    {
        return $schema->components([

            Forms\Components\DateTimePicker::make('fecha_hora')
                ->label('Fecha y hora')
                ->required(),

            Forms\Components\Textarea::make('descripcion')
                ->rows(4)
                ->required()
                ->columnSpanFull(),

            Forms\Components\Textarea::make('cambios_tratamiento')
                ->label('Cambios en tratamiento')
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\Textarea::make('respuesta_paciente')
                ->label('Respuesta del paciente')
                ->rows(3)
                ->columnSpanFull(),

            Grid::make(4)->schema([
                Forms\Components\TextInput::make('peso')
                    ->numeric()
                    ->suffix('kg'),

                Forms\Components\TextInput::make('temperatura')
                    ->numeric()
                    ->suffix('°C'),

                Forms\Components\TextInput::make('frecuencia_cardiaca')
                    ->numeric()
                    ->suffix('lpm'),

                Forms\Components\TextInput::make('frecuencia_respiratoria')
                    ->numeric()
                    ->suffix('rpm'),
            ]),

            Forms\Components\TextInput::make('estado_clinico')
                ->label('Estado clínico'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('fecha_hora')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('descripcion')
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\TextColumn::make('estado_clinico')
                    ->label('Estado'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Registrado')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }
}