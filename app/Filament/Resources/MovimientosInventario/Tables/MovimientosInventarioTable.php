<?php

namespace App\Filament\Resources\MovimientosInventario\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;

class MovimientosInventarioTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha / Hora')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('producto.nombre')
                    ->label('Producto / Medicamento')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => "SKU: " . ($record->producto?->codigo ?? 'N/A')),

                TextColumn::make('tipo_movimiento')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'entrada' => 'success',
                        'salida'  => 'danger',
                        'ajuste'  => 'info',
                        default   => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'entrada' => '🟢 Entrada (+)',
                        'salida'  => '🔴 Salida (-)',
                        'ajuste'  => '🔵 Ajuste (=)',
                        default   => ucfirst($state),
                    })
                    ->sortable(),

                TextColumn::make('motivo')
                    ->label('Motivo')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'compra'             => '📦 Compra',
                        'venta'              => '🏷️ Venta',
                        'ajuste_manual'      => '✏️ Ajuste Manual',
                        'conteo_fisico'      => '📋 Conteo Físico',
                        'merma'              => '⚠️ Merma / Daño',
                        'vencimiento'        => '⏳ Vencimiento',
                        'devolucion'         => '↩️ Devolución',
                        'anulacion_compra'   => '❌ Anul. Compra',
                        'inventario_inicial' => '🏁 Inv. Inicial',
                        default              => ucfirst(str_replace('_', ' ', $state)),
                    })
                    ->sortable(),

                TextColumn::make('cantidad')
                    ->label('Cantidad')
                    ->formatStateUsing(fn ($state, $record) =>
                        ($record->tipo_movimiento === 'entrada' ? '+' : ($record->tipo_movimiento === 'salida' ? '-' : '')) . $state
                    )
                    ->color(fn ($record) => match ($record->tipo_movimiento) {
                        'entrada' => 'success',
                        'salida'  => 'danger',
                        default   => 'info',
                    })
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('stock_anterior')
                    ->label('Stock Ant.')
                    ->sortable()
                    ->color('gray'),

                TextColumn::make('stock_nuevo')
                    ->label('Stock Resultante')
                    ->weight('bold')
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('costo_unitario')
                    ->label('Costo / Valor')
                    ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                    ->toggleable(),

                TextColumn::make('user.name')
                    ->label('Operador')
                    ->placeholder('Sistema')
                    ->toggleable(),

                TextColumn::make('observaciones')
                    ->label('Observaciones / Referencia')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->observaciones)
                    ->toggleable(),
            ])
            ->defaultSort('id_movimiento', 'desc')
            ->filters([
                SelectFilter::make('tipo_movimiento')
                    ->label('Tipo de Movimiento')
                    ->options([
                        'entrada' => 'Entrada (+)',
                        'salida'  => 'Salida (-)',
                        'ajuste'  => 'Ajuste (=)',
                    ]),

                SelectFilter::make('motivo')
                    ->label('Motivo / Causa')
                    ->options([
                        'compra'        => 'Compras a Proveedores',
                        'venta'         => 'Ventas / Facturación',
                        'ajuste_manual' => 'Ajustes Manuales',
                        'conteo_fisico' => 'Conteos Físicos',
                        'merma'         => 'Mermas y Daños',
                        'vencimiento'   => 'Caducidad / Vencimiento',
                        'devolucion'    => 'Devoluciones / Reingresos',
                    ]),

                SelectFilter::make('id_producto')
                    ->label('Producto')
                    ->relationship('producto', 'nombre')
                    ->searchable()
                    ->preload(),

                Filter::make('rango_fecha')
                    ->form([
                        DatePicker::make('desde')->label('Desde'),
                        DatePicker::make('hasta')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['desde'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['hasta'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ]);
    }
}
