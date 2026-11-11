<?php

namespace App\Filament\Resources\Productos\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;

class ProductosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('codigo')
                    ->label('Código')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nombre')
                    ->label('Producto')
                    ->searchable()
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('categoria.nombre')
                    ->label('Categoría')
                    ->badge()
                    ->color(fn ($record) => $record->categoria?->color ?? 'gray')
                    ->formatStateUsing(fn ($state, $record) =>
                        ($record->categoria?->icono ?? '') . ' ' . $state
                    )
                    ->sortable(),

                TextColumn::make('stock_actual')
                    ->label('Stock')
                    ->sortable()
                    ->color(fn ($record) =>
                        $record->stock_actual <= $record->stock_minimo ? 'danger' : 'success'
                    ),

                TextColumn::make('precio_compra')
                    ->label('Costo')
                    ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('precio_venta')
                    ->label('Precio Venta')
                    ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                    ->sortable(),

                TextColumn::make('fecha_vencimiento')
                    ->label('Vencimiento')
                    ->date('d/m/Y')
                    ->sortable(),

                IconColumn::make('activo')
                    ->boolean()
                    ->label('Activo'),
            ])
            ->defaultSort('nombre')
            ->filters([
                SelectFilter::make('id_categoria')
                    ->label('Categoría')
                    ->relationship('categoria', 'nombre')
                    ->searchable()
                    ->preload(),

                Filter::make('bajo_stock')
                    ->label('⚠️ Bajo Stock')
                    ->query(fn (Builder $query) => $query->whereColumn('stock_actual', '<=', 'stock_minimo')),

                Filter::make('sin_categoria')
                    ->label('Sin categoría asignada')
                    ->query(fn (Builder $query) => $query->whereNull('id_categoria')),
            ])
            ->recordActions([
                \Filament\Actions\Action::make('ajustar_stock')
                    ->label('Ajustar Stock')
                    ->icon('heroicon-o-arrows-up-down')
                    ->color('warning')
                    ->authorize('crear_ajustes_inventario')
                    ->visible(fn () => auth()->user()?->can('crear_ajustes_inventario') ?? false)
                    ->modalHeading(fn ($record) => "Ajuste de Stock: {$record->nombre}")
                    ->modalDescription(fn ($record) => "Stock actual: {$record->stock_actual} unidades.")
                    ->modalSubmitActionLabel('Aplicar Ajuste')
                    ->form([
                        \Filament\Forms\Components\Select::make('tipo_movimiento')
                            ->label('Tipo de Ajuste')
                            ->options([
                                'entrada' => '➕ Entrada manual (Hallazgo de existencias)',
                                'salida'  => '➖ Salida manual (Merma / Daño / Vencimiento)',
                                'ajuste'  => '🎯 Fijar Conteo Físico (Nuevo stock exacto)',
                            ])
                            ->default('ajuste')
                            ->required(),

                        \Filament\Forms\Components\TextInput::make('cantidad')
                            ->label('Cantidad / Nuevo Stock')
                            ->numeric()
                            ->minValue(0)
                            ->required(),

                        \Filament\Forms\Components\Select::make('motivo')
                            ->label('Motivo')
                            ->options([
                                'ajuste_manual' => 'Ajuste Manual Administrativo',
                                'conteo_fisico' => 'Conteo Físico',
                                'merma'         => 'Merma o Deterioro',
                                'vencimiento'   => 'Caducidad / Descarte',
                            ])
                            ->default('ajuste_manual')
                            ->required(),

                        \Filament\Forms\Components\Textarea::make('observaciones')
                            ->label('Justificación')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->action(function ($record, array $data) {
                        $mov = $record->registrarMovimiento(
                            tipo: $data['tipo_movimiento'],
                            cantidad: (int) $data['cantidad'],
                            motivo: $data['motivo'],
                            costoUnitario: (float) ($record->precio_compra > 0 ? $record->precio_compra : $record->precio_venta),
                            referencia: null,
                            observaciones: $data['observaciones'],
                            userId: auth()->id()
                        );

                        \Filament\Notifications\Notification::make()
                            ->title('Stock Actualizado')
                            ->success()
                            ->body("Stock anterior: {$mov->stock_anterior} | Nuevo stock: {$mov->stock_nuevo}.")
                            ->send();
                    }),

                ViewAction::make()->modal(),
                EditAction::make()->modal(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
