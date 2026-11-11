<?php

namespace App\Filament\Resources\Compras\Schemas;

use App\Models\Empleado;
use App\Models\Producto;
use App\Models\Proveedor;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([
                // 1. DATOS DEL PROVEEDOR Y FACTURACIÓN
                Section::make('Información del Proveedor y Comprobante')
                    ->description('Seleccione el suplidor y el comprobante fiscal o factura.')
                    ->icon('heroicon-o-truck')
                    ->columnSpan(7)
                    ->schema([
                        Select::make('id_proveedor')
                            ->label('Proveedor / Suplidor')
                            ->relationship('proveedor', 'nombre_razon_social')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('nombre_razon_social')
                                    ->label('Razón Social')
                                    ->required()
                                    ->maxLength(150),
                                TextInput::make('rnc_cedula')
                                    ->label('RNC / Cédula')
                                    ->maxLength(25),
                                TextInput::make('telefono')
                                    ->label('Teléfono')
                                    ->tel(),
                            ]),

                        Grid::make(2)->schema([
                            TextInput::make('numero_factura_proveedor')
                                ->label('Factura del Proveedor / BCF')
                                ->maxLength(100)
                                ->placeholder('Ej: FAC-8932 o B0100004521'),

                            Select::make('id_empleado')
                                ->label('Receptor / Responsable')
                                ->options(fn () => Empleado::query()->where('activo', true)->get()->pluck('nombre_completo', 'id_empleado'))
                                ->searchable()
                                ->placeholder('Seleccione empleado receptor')
                                ->nullable(),
                        ]),
                    ]),

                // 2. PARÁMETROS DE LA COMPRA Y CONDICIONES
                Section::make('Estado y Condiciones de Pago')
                    ->description('Vigencia y condiciones comerciales.')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->columnSpan(5)
                    ->schema([
                        TextInput::make('numero_compra')
                            ->label('Número de Compra')
                            ->placeholder('Auto-generado (COM-XXXXX)')
                            ->disabled()
                            ->dehydrated(),

                        Grid::make(2)->schema([
                            DatePicker::make('fecha_compra')
                                ->label('Fecha de Compra')
                                ->default(now())
                                ->required(),

                            Select::make('estado')
                                ->label('Estado')
                                ->options([
                                    'recibida'  => '🟢 Recibida (Ingresa Stock)',
                                    'pendiente' => '🟡 Orden Pendiente',
                                ])
                                ->default('recibida')
                                ->disabled(fn (string $operation) => $operation === 'edit')
                                ->dehydrated()
                                ->required(),
                        ]),

                        Select::make('metodo_pago')
                            ->label('Método / Condición de Pago')
                            ->options([
                                'efectivo'      => '💵 Efectivo',
                                'transferencia' => '🏦 Transferencia Bancaria',
                                'credito'       => '⏳ Crédito Comercial (CXP)',
                                'cheque'        => '📄 Cheque',
                            ])
                            ->default('efectivo')
                            ->required(),
                    ]),

                // 3. DETALLE DE PRODUCTOS E INSUMOS
                Section::make('Artículos, Medicamentos e Insumos Ingresados')
                    ->description('Especifique los productos comprados, cantidades recibidas, costos, lotes y fechas de vencimiento.')
                    ->icon('heroicon-o-shopping-bag')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('detalles')
                            ->relationship('detalles')
                            ->label('')
                            ->columns(12)
                            ->schema([
                                Select::make('id_producto')
                                    ->label('Producto / Medicamento')
                                    ->options(Producto::all()->pluck('nombre', 'id_producto'))
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, $set, $get) {
                                        if ($state) {
                                            $prod = Producto::find($state);
                                            if ($prod) {
                                                $costo = $prod->precio_compra > 0 ? $prod->precio_compra : $prod->precio_venta;
                                                $set('precio_unitario', $costo);
                                                $cant = floatval($get('cantidad') ?: 1);
                                                $set('subtotal', number_format($cant * floatval($costo), 2, '.', ''));
                                            }
                                        }
                                    })
                                    ->columnSpan(4),

                                TextInput::make('cantidad')
                                    ->label('Cantidad')
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->maxValue(99999)
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, $get, $set) {
                                        $cant = floatval($state ?: 0);
                                        $costo = floatval($get('precio_unitario') ?: 0);
                                        $set('subtotal', number_format($cant * $costo, 2, '.', ''));
                                    })
                                    ->columnSpan(2),

                                TextInput::make('precio_unitario')
                                    ->label('Costo Unitario (RD$)')
                                    ->numeric()
                                    ->prefix('RD$')
                                    ->default(0.00)
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, $get, $set) {
                                        $cant = floatval($get('cantidad') ?: 0);
                                        $costo = floatval($state ?: 0);
                                        $set('subtotal', number_format($cant * $costo, 2, '.', ''));
                                    })
                                    ->columnSpan(2),

                                TextInput::make('subtotal')
                                    ->label('Subtotal (RD$)')
                                    ->numeric()
                                    ->prefix('RD$')
                                    ->default(0.00)
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(2),

                                TextInput::make('lote')
                                    ->label('Lote')
                                    ->maxLength(100)
                                    ->placeholder('L-XXXX')
                                    ->columnSpan(1),

                                DatePicker::make('fecha_vencimiento')
                                    ->label('Vencimiento')
                                    ->columnSpan(1),
                            ])
                            ->live()
                            ->afterStateUpdated(function ($state, $set, $get) {
                                $detalles = $state ?? [];
                                $subtotal = 0;
                                foreach ($detalles as $item) {
                                    $cant = floatval($item['cantidad'] ?? 0);
                                    $costo = floatval($item['precio_unitario'] ?? 0);
                                    $subtotal += ($cant * $costo);
                                }
                                $set('subtotal', number_format($subtotal, 2, '.', ''));
                                $impuestoPorc = floatval($get('impuesto') ?? 0);
                                $impuestoMonto = $subtotal * ($impuestoPorc / 100);
                                $total = $subtotal + $impuestoMonto;
                                $set('total', number_format($total, 2, '.', ''));
                            })
                            ->reorderable(false)
                            ->addActionLabel('+ Agregar Producto a la Compra')
                            ->columnSpanFull(),
                    ]),

                // 4. OBSERVACIONES Y RESUMEN DE TOTALES
                Section::make('Observaciones')
                    ->icon('heroicon-o-chat-bubble-bottom-center-text')
                    ->columnSpan(7)
                    ->schema([
                        Textarea::make('observaciones')
                            ->label('Notas de Recepción / Almacén')
                            ->placeholder('Detalles de la entrega, empaque, transportista...')
                            ->maxLength(1000)
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Liquidación de la Compra')
                    ->icon('heroicon-o-calculator')
                    ->columnSpan(5)
                    ->schema([
                        TextInput::make('subtotal')
                            ->label('Subtotal Compra')
                            ->numeric()
                            ->prefix('RD$')
                            ->default(0.00)
                            ->disabled()
                            ->dehydrated(),

                        Grid::make(2)->schema([
                            TextInput::make('impuesto')
                                ->label('Impuesto (% ITBIS)')
                                ->numeric()
                                ->default(0)
                                ->minValue(0)
                                ->maxValue(100)
                                ->step(0.01)
                                ->suffix('%')
                                ->live()
                                ->afterStateUpdated(function ($state, $get, $set) {
                                    $subtotal = floatval($get('subtotal') ?? 0);
                                    $impuestoPorc = floatval($state ?? 0);
                                    $impuestoMonto = $subtotal * ($impuestoPorc / 100);
                                    $total = $subtotal + $impuestoMonto;
                                    $set('total', number_format($total, 2, '.', ''));
                                }),

                            TextInput::make('total')
                                ->label('TOTAL DE LA COMPRA')
                                ->numeric()
                                ->prefix('RD$')
                                ->default(0.00)
                                ->disabled()
                                ->dehydrated(),
                        ]),
                    ]),
            ]);
    }
}
