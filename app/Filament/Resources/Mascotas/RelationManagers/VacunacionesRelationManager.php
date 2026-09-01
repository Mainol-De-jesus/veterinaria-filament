<?php

namespace App\Filament\Resources\Mascotas\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Actions;

class VacunacionesRelationManager extends RelationManager
{
    protected static string $relationship = 'vacunaciones';
    protected static ?string $title = 'Historial de Vacunación';
    protected static ?string $modelLabel = 'Vacunación';
    protected static ?string $pluralModelLabel = 'Vacunaciones';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('id_vacuna')
                ->relationship('vacuna', 'nombre', fn ($query, $livewire) => 
                    $query->where('estado', true)->when(
                        $livewire->getOwnerRecord()->raza?->id_especie,
                        fn ($q, $especieId) => $q->where('id_especie', $especieId)
                    )
                )
                ->searchable()
                ->preload()
                ->required()
                ->label('Vacuna'),

            Forms\Components\DatePicker::make('fecha_aplicacion')
                ->default(now())
                ->required()
                ->label('Fecha de Aplicación'),

            Forms\Components\TimePicker::make('hora_aplicacion')
                ->seconds(false)
                ->label('Hora de Aplicación'),

            Forms\Components\DatePicker::make('proxima_fecha')
                ->label('Próxima Fecha (Refuerzo)'),

            Forms\Components\TextInput::make('peso')
                ->numeric()
                ->suffix('kg')
                ->label('Peso'),

            Forms\Components\TextInput::make('temperatura')
                ->numeric()
                ->suffix('°C')
                ->label('Temperatura'),

            Forms\Components\Select::make('estado_vacuna')
                ->options([
                    'pendiente' => 'Pendiente',
                    'confirmada' => 'Confirmada',
                    'vencida' => 'Vencida',
                    'reagendada' => 'Reagendada',
                    'cancelada' => 'Cancelada',
                ])
                ->default('pendiente')
                ->required()
                ->label('Estado de Vacunación'),

            Forms\Components\Toggle::make('confirmado')
                ->label('¿Confirmado por el propietario?'),

            Forms\Components\Textarea::make('observaciones')
                ->rows(3)
                ->columnSpanFull()
                ->label('Observaciones'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('vacuna.nombre')
                    ->sortable()
                    ->label('Vacuna'),
                Tables\Columns\TextColumn::make('fecha_aplicacion')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Fecha Aplicación'),
                Tables\Columns\TextColumn::make('proxima_fecha')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Siguiente Dosis'),
                Tables\Columns\TextColumn::make('peso')
                    ->suffix(' kg')
                    ->label('Peso'),
                Tables\Columns\TextColumn::make('estado_vacuna')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pendiente' => 'warning',
                        'confirmada' => 'success',
                        'vencida' => 'danger',
                        'reagendada' => 'primary',
                        'cancelada' => 'gray',
                        default => 'gray',
                    })
                    ->label('Estado'),
                Tables\Columns\IconColumn::make('confirmado')
                    ->boolean()
                    ->label('Confirmado'),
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
