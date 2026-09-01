<?php

namespace App\Filament\Resources\Productos\Schemas;

use App\Models\Categoria;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ProductoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Información del Producto')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('codigo')
                            ->label('Código / SKU')
                            ->unique('productos', 'codigo', ignoreRecord: true)
                            ->placeholder('Ej: MED-001'),

                        TextInput::make('nombre')
                            ->label('Nombre del Producto')
                            ->required()
                            ->maxLength(255),

                        Select::make('id_categoria')
                            ->label('Categoría')
                            ->relationship('categoria', 'nombre')
                            ->getOptionLabelFromRecordUsing(
                                fn (Categoria $record) => "{$record->icono} {$record->nombre}"
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('icono')
                                    ->label('Ícono (emoji)')
                                    ->default('📦')
                                    ->required(),
                                TextInput::make('nombre')
                                    ->label('Nombre')
                                    ->required(),
                                Select::make('color')
                                    ->label('Color')
                                    ->options([
                                        'gray'    => 'Gris',
                                        'primary' => 'Azul',
                                        'success' => 'Verde',
                                        'warning' => 'Amarillo',
                                        'danger'  => 'Rojo',
                                        'info'    => 'Celeste',
                                    ])
                                    ->default('gray'),
                            ]),

                        Textarea::make('descripcion')
                            ->label('Descripción')
                            ->rows(3),
                    ]),

                Section::make('Inventario y Precios')
                    ->columnSpan(1)
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('stock_actual')
                                ->label('Stock Actual')
                                ->numeric()
                                ->default(0)
                                ->required(),

                            TextInput::make('stock_minimo')
                                ->label('Stock Mínimo Alerta')
                                ->numeric()
                                ->default(5)
                                ->required(),
                        ]),

                        TextInput::make('precio_venta')
                            ->label('Precio de Venta')
                            ->numeric()
                            ->prefix('$')
                            ->step(0.01)
                            ->required(),

                        Grid::make(2)->schema([
                            TextInput::make('lote')
                                ->label('Lote')
                                ->placeholder('LOTE-1234'),

                            DatePicker::make('fecha_vencimiento')
                                ->label('Fecha Vencimiento'),
                        ]),

                        Toggle::make('activo')
                            ->label('Disponible para Venta / Prescripción')
                            ->default(true),
                    ]),
            ]);
    }
}
