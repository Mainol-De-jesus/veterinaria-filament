<?php

namespace App\Filament\Resources\Productos\Schemas;

use App\Models\Categoria;
use App\Support\FormValidation;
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
                            ->maxLength(50)
                            ->regex('/^[A-Za-z0-9\-_]+$/')
                            ->validationMessages([
                                'regex' => 'El código o SKU solo permite letras, números, guiones y guiones bajos.',
                                'max'   => 'El código no puede exceder 50 caracteres.',
                            ])
                            ->unique('productos', 'codigo', ignoreRecord: true)
                            ->placeholder('Ej: MED-001'),

                        TextInput::make('nombre')
                            ->label('Nombre del Producto')
                            ->required()
                            ->maxLength(150)
                            ->placeholder('Ej: Amoxicilina 500mg (Frasco 60ml)'),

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
                                    ->maxLength(10)
                                    ->default('📦')
                                    ->required(),
                                FormValidation::soloLetras('nombre', 'Nombre', true, 100, false, 'Ej: Antibióticos'),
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
                            ->maxLength(1000)
                            ->rows(3),
                    ]),

                Section::make('Inventario y Precios')
                    ->columnSpan(1)
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('stock_actual')
                                ->label('Stock Actual')
                                ->integer()
                                ->minValue(0)
                                ->maxValue(999999)
                                ->default(0)
                                ->required(),

                            TextInput::make('stock_minimo')
                                ->label('Stock Mínimo Alerta')
                                ->integer()
                                ->minValue(0)
                                ->maxValue(999999)
                                ->default(5)
                                ->required(),
                        ]),

                        Grid::make(2)->schema([
                            FormValidation::moneda('precio_compra', 'Costo de Compra', false, 0.00, 999999.99),
                            FormValidation::moneda('precio_venta', 'Precio de Venta', true, 0.00, 999999.99),
                        ]),

                        Grid::make(2)->schema([
                            TextInput::make('lote')
                                ->label('Lote')
                                ->maxLength(50)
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
