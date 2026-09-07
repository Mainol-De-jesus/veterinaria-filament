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

                TextColumn::make('precio_venta')
                    ->label('Precio')
                    ->money('USD')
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
