<?php

namespace App\Filament\Resources\Consultas\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Actions;

class RecetasRelationManager extends RelationManager
{
    protected static string $relationship = 'recetas';
    protected static ?string $title = 'Recetas médicas';

    public function form(Schema $schema): Schema
    {
        return $schema->components([

            Forms\Components\TextInput::make('medicamento')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('dosis')
                ->numeric()
                ->required(),

            Forms\Components\Select::make('unidad_medida')
                ->options([
                    'mg' => 'mg',
                    'g' => 'g',
                    'ml' => 'ml',
                    'cc' => 'cc',
                    'tableta' => 'Tableta',
                ])
                ->required(),

            Forms\Components\TextInput::make('via_administracion'),

            Forms\Components\TextInput::make('frecuencia_valor')
                ->numeric()
                ->required(),

            Forms\Components\Select::make('frecuencia_tipo')
                ->options([
                    'horas' => 'Horas',
                    'dias' => 'Días',
                    'semanas' => 'Semanas',
                ])
                ->required(),

            Forms\Components\DatePicker::make('fecha_inicio'),

            Forms\Components\DatePicker::make('fecha_fin'),

            Forms\Components\TextInput::make('duracion_dias')
                ->numeric(),

            Forms\Components\Textarea::make('indicaciones')
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\Textarea::make('observaciones')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('medicamento')->searchable(),
                Tables\Columns\TextColumn::make('dosis'),
                Tables\Columns\TextColumn::make('unidad_medida'),
                Tables\Columns\TextColumn::make('frecuencia_valor')
                    ->formatStateUsing(fn ($record) =>
                        $record->frecuencia_valor . ' ' . $record->frecuencia_tipo
                    ),
                Tables\Columns\TextColumn::make('fecha_inicio')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('fecha_fin')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d/m/Y H:i'),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\DeleteAction::make(),
            ]);
    }
}
