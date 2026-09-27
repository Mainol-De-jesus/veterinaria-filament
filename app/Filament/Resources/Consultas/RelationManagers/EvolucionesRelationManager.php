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
                ->maxLength(2000)
                ->columnSpanFull(),

            Forms\Components\Textarea::make('cambios_tratamiento')
                ->label('Cambios en tratamiento')
                ->maxLength(2000)
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\Textarea::make('respuesta_paciente')
                ->label('Respuesta del paciente')
                ->maxLength(2000)
                ->rows(3)
                ->columnSpanFull(),

            Grid::make(4)->schema([
                \App\Support\FormValidation::peso('peso', 'Peso', false, 999.00),

                \App\Support\FormValidation::temperatura('temperatura', 'Temperatura', false),

                \App\Support\FormValidation::frecuencia('frecuencia_cardiaca', 'Frec. cardíaca', 'lpm', false, 999),

                \App\Support\FormValidation::frecuencia('frecuencia_respiratoria', 'Frec. respiratoria', 'rpm', false, 999),
            ]),

            Forms\Components\TextInput::make('estado_clinico')
                ->label('Estado clínico')
                ->maxLength(100)
                ->regex('/^[\p{L}\s\,\-]+$/u')
                ->validationMessages([
                    'regex' => 'Solo se permiten letras, espacios, comas o guiones.',
                ])
                ->placeholder('Ej: Estable, En recuperación'),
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