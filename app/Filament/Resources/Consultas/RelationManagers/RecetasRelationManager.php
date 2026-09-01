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

            Forms\Components\Select::make('id_producto')
                ->label('Medicamento del Inventario')
                ->relationship('producto', 'nombre', fn ($query) => $query->where('activo', true))
                ->searchable()
                ->preload()
                ->nullable()
                ->live()
                ->afterStateUpdated(function ($state, $set) {
                    if ($state) {
                        $producto = \App\Models\Producto::find($state);
                        if ($producto) {
                            $set('medicamento', $producto->nombre);
                        }
                    }
                })
                ->helperText('Opcional: al seleccionar un producto del inventario se auto-completa el nombre.'),

            Forms\Components\TextInput::make('medicamento')
                ->label('Nombre del Medicamento')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('dosis')
                ->numeric()
                ->required(),

            Forms\Components\Select::make('unidad_medida')
                ->options([
                    'mg'      => 'mg',
                    'g'       => 'g',
                    'ml'      => 'ml',
                    'cc'      => 'cc',
                    'tableta' => 'Tableta',
                    'capsula' => 'Cápsula',
                    'gotas'   => 'Gotas',
                ])
                ->required(),

            Forms\Components\TextInput::make('via_administracion')
                ->label('Vía de Administración'),

            Forms\Components\TextInput::make('frecuencia_valor')
                ->label('Frecuencia (valor)')
                ->numeric()
                ->required(),

            Forms\Components\Select::make('frecuencia_tipo')
                ->label('Frecuencia (tipo)')
                ->options([
                    'horas'   => 'Horas',
                    'dias'    => 'Días',
                    'semanas' => 'Semanas',
                ])
                ->required(),

            Forms\Components\DatePicker::make('fecha_inicio')
                ->label('Fecha Inicio'),

            Forms\Components\DatePicker::make('fecha_fin')
                ->label('Fecha Fin'),

            Forms\Components\TextInput::make('duracion_dias')
                ->label('Duración (días)')
                ->numeric(),

            Forms\Components\Textarea::make('indicaciones')
                ->label('Indicaciones al Propietario')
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
