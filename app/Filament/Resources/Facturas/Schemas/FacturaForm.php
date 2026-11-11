<?php

namespace App\Filament\Resources\Facturas\Schemas;

use App\Models\Producto;
use App\Models\Mascota;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class FacturaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([

                // -------------------------------------------------------------
                // 1. DATOS DEL CLIENTE Y PACIENTE (6 Columnas)
                // -------------------------------------------------------------
                Section::make('Cliente y Paciente')
                    ->description('Seleccione el cliente responsable y la mascota asociada.')
                    ->icon('heroicon-o-user')
                    ->columnSpan(7)
                    ->schema([
                        Select::make('id_cliente')
                            ->label('Cliente / Propietario')
                            ->relationship('cliente', 'nombre')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido} (Cédula: {$record->cedula})")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                $set('id_mascota', null);
                                $set('id_consulta', null);
                            }),

                        Grid::make(2)->schema([
                            Select::make('id_mascota')
                                ->label('Mascota / Paciente')
                                ->relationship('mascota', 'nombre', function ($query, $get) {
                                    $clienteId = $get('id_cliente');
                                    if ($clienteId) {
                                        $query->where('id_cliente', $clienteId);
                                    }
                                    return $query;
                                })
                                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} ({$record->raza?->nombre})")
                                ->searchable()
                                ->preload()
                                ->nullable()
                                ->live()
                                ->afterStateUpdated(function ($state, $set) {
                                    if ($state) {
                                        $mascota = Mascota::find($state);
                                        if ($mascota && $mascota->id_cliente) {
                                            $set('id_cliente', $mascota->id_cliente);
                                        }
                                    }
                                }),

                            Select::make('id_consulta')
                                ->label('Consulta Médica (Opcional)')
                                ->relationship('consulta', 'id_consulta', function ($query, $get) {
                                    $mascotaId = $get('id_mascota');
                                    if ($mascotaId) {
                                        $query->where('id_mascota', $mascotaId);
                                    }
                                    return $query->orderBy('id_consulta', 'desc');
                                })
                                ->getOptionLabelFromRecordUsing(fn ($record) => "#{$record->id_consulta} - {$record->created_at?->format('d/m/Y')}")
                                ->searchable()
                                ->nullable(),
                        ]),
                    ]),

                // -------------------------------------------------------------
                // 2. DATOS DE EMISIÓN Y ESTADO (5 Columnas)
                // -------------------------------------------------------------
                Section::make('Información del Comprobante')
                    ->description('Parámetros de facturación y estado.')
                    ->icon('heroicon-o-document-text')
                    ->columnSpan(5)
                    ->schema([
                        TextInput::make('numero_factura')
                            ->label('Número de Factura')
                            ->placeholder('Auto-generado (FAC-XXXXX)')
                            ->disabled()
                            ->dehydrated(),

                        Grid::make(2)->schema([
                            DatePicker::make('fecha_emision')
                                ->label('Fecha de Emisión')
                                ->default(now())
                                ->required(),

                            Select::make('estado')
                                ->label('Estado de Pago')
                                ->options(fn ($record) => [
                                    'pendiente' => '🟡 Pendiente',
                                    'pagada'    => '🟢 Pagada',
                                    ...((auth()->user()?->can('anular_facturas') ?? false)
                                        || $record?->estado === 'anulada'
                                        ? ['anulada' => '🔴 Anulada']
                                        : []),
                                ])
                                ->default('pendiente')
                                ->disabled()
                                ->dehydrated()
                                ->required(),
                        ]),
                    ]),

                // -------------------------------------------------------------
                // 3. ÍTEMS Y DETALLE DE FACTURA (12 Columnas Full)
                // -------------------------------------------------------------
                Section::make('Detalle de Servicios y Medicamentos')
                    ->description('Agregue los conceptos, medicamentos de farmacia o servicios aplicados.')
                    ->icon('heroicon-o-shopping-cart')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('detalles')
                            ->relationship('detalles')
                            ->label('')
                            ->columns(12)
                            ->schema([
                                Select::make('id_producto')
                                    ->label('Catálogo / Farmacia (Opcional)')
                                    ->options(Producto::where('activo', true)->pluck('nombre', 'id_producto'))
                                    ->searchable()
                                    ->preload()
                                    ->nullable()
                                    ->live()
                                    ->afterStateUpdated(function ($state, $set, $get) {
                                        if ($state) {
                                            $producto = Producto::find($state);
                                            if ($producto) {
                                                $set('concepto', $producto->nombre);
                                                $set('precio_unitario', $producto->precio_venta);
                                                $cant = floatval($get('cantidad') ?: 1);
                                                $sub = $cant * floatval($producto->precio_venta);
                                                $set('subtotal', number_format($sub, 2, '.', ''));
                                            }
                                        }
                                    })
                                    ->columnSpan(6),

                                TextInput::make('concepto')
                                    ->label('Descripción / Concepto del Cobro')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Ej: Consulta Médica, Vacuna Séxtuple, Cirugía...')
                                    ->columnSpan(6),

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
                                        $precio = floatval($get('precio_unitario') ?: 0);
                                        $set('subtotal', number_format($cant * $precio, 2, '.', ''));
                                    })
                                    ->columnSpan(4),

                                TextInput::make('precio_unitario')
                                    ->label('Precio Unitario (RD$)')
                                    ->numeric()
                                    ->prefix('RD$')
                                    ->default(0.00)
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->maxValue(999999.99)
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, $get, $set) {
                                        $cant = floatval($get('cantidad') ?: 0);
                                        $precio = floatval($state ?: 0);
                                        $set('subtotal', number_format($cant * $precio, 2, '.', ''));
                                    })
                                    ->columnSpan(4),

                                TextInput::make('subtotal')
                                    ->label('Subtotal Ítem (RD$)')
                                    ->numeric()
                                    ->prefix('RD$')
                                    ->default(0.00)
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(4),
                            ])
                            ->live()
                            ->afterStateUpdated(function ($state, $set, $get) {
                                $detalles = $state ?? [];
                                $subtotal = 0;
                                foreach ($detalles as $item) {
                                    $cant = floatval($item['cantidad'] ?? 0);
                                    $precio = floatval($item['precio_unitario'] ?? 0);
                                    $subtotal += ($cant * $precio);
                                }
                                $set('subtotal', number_format($subtotal, 2, '.', ''));
                                $impuestoPorc = floatval($get('impuesto') ?? 0);
                                $impuestoMonto = $subtotal * ($impuestoPorc / 100);
                                $total = $subtotal + $impuestoMonto;
                                $set('total', number_format($total, 2, '.', ''));
                            })
                            ->reorderable(false)
                            ->addActionLabel('+ Agregar Ítem / Servicio')
                            ->columnSpanFull(),
                    ]),

                // -------------------------------------------------------------
                // 4. OBSERVACIONES (7 Columnas) & RESUMEN DE TOTALES (5 Columnas)
                // -------------------------------------------------------------
                Section::make('Notas Adicionales')
                    ->icon('heroicon-o-chat-bubble-bottom-center-text')
                    ->columnSpan(7)
                    ->schema([
                        Textarea::make('observaciones')
                            ->label('Observaciones / Condiciones de Pago')
                            ->maxLength(1000)
                            ->placeholder('Escriba notas adicionales o instrucciones para el cliente...')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Liquidación de Totales')
                    ->icon('heroicon-o-calculator')
                    ->columnSpan(5)
                    ->schema([
                        TextInput::make('subtotal')
                            ->label('Subtotal')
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
                                ->label('TOTAL A COBRAR (RD$)')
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
