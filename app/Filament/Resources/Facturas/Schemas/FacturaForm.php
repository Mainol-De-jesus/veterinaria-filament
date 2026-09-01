<?php

namespace App\Filament\Resources\Facturas\Schemas;

use App\Models\Producto;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FacturaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Datos del Cliente')
                ->columns(3)
                ->schema([
                    Select::make('id_cliente')
                        ->label('Cliente / Propietario')
                        ->relationship('cliente', 'nombre')
                        ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido} (Cédula: {$record->cedula})")
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(fn ($set) => $set('id_mascota', null)),

                    Select::make('id_mascota')
                        ->label('Mascota')
                        ->relationship('mascota', 'nombre')
                        ->searchable()
                        ->preload()
                        ->nullable(),

                    Select::make('id_consulta')
                        ->label('Consulta Asociada')
                        ->relationship('consulta', 'id_consulta')
                        ->getOptionLabelFromRecordUsing(fn ($record) => "#{$record->id_consulta} - {$record->mascota?->nombre} ({$record->created_at?->format('d/m/Y')})")
                        ->searchable()
                        ->nullable(),
                ]),

            Section::make('Información de la Factura')
                ->columns(3)
                ->schema([
                    TextInput::make('numero_factura')
                        ->label('Número de Factura')
                        ->placeholder('Auto-generado')
                        ->disabled()
                        ->dehydrated(),

                    DatePicker::make('fecha_emision')
                        ->label('Fecha de Emisión')
                        ->default(now())
                        ->required(),

                    Select::make('estado')
                        ->options([
                            'pendiente' => 'Pendiente',
                            'pagada'    => 'Pagada',
                            'anulada'   => 'Anulada',
                        ])
                        ->default('pendiente')
                        ->required(),
                ]),

            Section::make('Ítems Facturados')
                ->schema([
                    Repeater::make('detalles')
                        ->relationship('detalles')
                        ->label('')
                        ->columns(5)
                        ->schema([
                            Select::make('id_producto')
                                ->label('Producto del Catálogo')
                                ->options(Producto::where('activo', true)->pluck('nombre', 'id_producto'))
                                ->searchable()
                                ->nullable()
                                ->live()
                                ->afterStateUpdated(function ($state, $set) {
                                    if ($state) {
                                        $producto = Producto::find($state);
                                        if ($producto) {
                                            $set('concepto', $producto->nombre);
                                            $set('precio_unitario', $producto->precio_venta);
                                        }
                                    }
                                })
                                ->columnSpan(2),

                            TextInput::make('concepto')
                                ->label('Concepto / Descripción')
                                ->required()
                                ->columnSpan(2),

                            TextInput::make('cantidad')
                                ->label('Cantidad')
                                ->numeric()
                                ->default(1)
                                ->required()
                                ->live()
                                ->afterStateUpdated(function ($state, $get, $set) {
                                    $set('subtotal', (float) $state * (float) $get('precio_unitario'));
                                }),

                            TextInput::make('precio_unitario')
                                ->label('Precio Unit.')
                                ->numeric()
                                ->prefix('$')
                                ->required()
                                ->live()
                                ->afterStateUpdated(function ($state, $get, $set) {
                                    $set('subtotal', (float) $get('cantidad') * (float) $state);
                                }),

                            TextInput::make('subtotal')
                                ->label('Subtotal')
                                ->numeric()
                                ->prefix('$')
                                ->disabled()
                                ->dehydrated(),
                        ])
                        ->reorderable(false)
                        ->addActionLabel('+ Agregar Ítem')
                        ->columnSpanFull(),
                ]),

            Section::make('Totales')
                ->columns(3)
                ->schema([
                    TextInput::make('subtotal')
                        ->label('Subtotal')
                        ->numeric()
                        ->prefix('$')
                        ->disabled()
                        ->dehydrated(),

                    TextInput::make('impuesto')
                        ->label('Impuesto (ITBIS %)')
                        ->numeric()
                        ->default(0)
                        ->suffix('%'),

                    TextInput::make('total')
                        ->label('TOTAL')
                        ->numeric()
                        ->prefix('$')
                        ->disabled()
                        ->dehydrated(),
                ]),

            Textarea::make('observaciones')
                ->label('Observaciones / Notas')
                ->columnSpanFull(),
        ]);
    }
}
