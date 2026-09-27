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
            \App\Support\FormValidation::soloLetras('nombre', 'Nombre de la mascota', true, 60, false, 'Ej: Luna'),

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
                ->regex('/^[\p{L}\s\,\-]+$/u')
                ->validationMessages([
                    'regex' => 'Solo se permiten letras, espacios, comas o guiones.',
                    'max'   => 'El color no puede exceder 100 caracteres.',
                ])
                ->placeholder('Ej: Marrón con manchas blancas')
                ->label('Color/Señas particulares'),

            Forms\Components\DatePicker::make('fecha_nacimiento')
                ->label('Fecha de nacimiento'),

            \App\Support\FormValidation::peso('peso', 'Peso actual', false, 500.00),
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
