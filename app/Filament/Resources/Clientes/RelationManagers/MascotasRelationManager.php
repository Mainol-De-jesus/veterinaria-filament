<?php

namespace App\Filament\Resources\Clientes\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Actions;

class MascotasRelationManager extends RelationManager
{
    protected static string $relationship = 'mascotas';
    protected static ?string $title = 'Mascotas registradas';
    protected static ?string $modelLabel = 'Mascota';
    protected static ?string $pluralModelLabel = 'Mascotas';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\TextInput::make('nombre')
                ->required()
                ->maxLength(255)
                ->label('Nombre de la mascota'),

            Forms\Components\Select::make('id_raza')
                ->relationship('raza', 'nombre')
                ->searchable()
                ->preload()
                ->required()
                ->label('Raza'),

            Forms\Components\Select::make('sexo')
                ->options([
                    'M' => 'Macho (M)',
                    'H' => 'Hembra (H)',
                ])
                ->required()
                ->label('Sexo'),

            Forms\Components\TextInput::make('color')
                ->maxLength(100)
                ->label('Color/Señas particulares'),

            Forms\Components\DatePicker::make('fecha_nacimiento')
                ->label('Fecha de nacimiento'),

            Forms\Components\TextInput::make('peso')
                ->numeric()
                ->suffix('kg')
                ->placeholder('0.00')
                ->label('Peso actual'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nombre')
                    ->searchable()
                    ->sortable()
                    ->label('Nombre'),
                Tables\Columns\TextColumn::make('raza.nombre')
                    ->sortable()
                    ->label('Raza'),
                Tables\Columns\TextColumn::make('sexo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'M' => 'info',
                        'H' => 'danger',
                        default => 'gray',
                    })
                    ->label('Sexo'),
                Tables\Columns\TextColumn::make('color')
                    ->label('Color'),
                Tables\Columns\TextColumn::make('fecha_nacimiento')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Fecha Nacimiento'),
                Tables\Columns\TextColumn::make('peso')
                    ->numeric(2)
                    ->suffix(' kg')
                    ->label('Peso'),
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
