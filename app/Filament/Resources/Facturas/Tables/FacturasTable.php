<?php

namespace App\Filament\Resources\Facturas\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class FacturasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero_factura')
                    ->label('Factura #')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('cliente.nombre')
                    ->label('Cliente')
                    ->formatStateUsing(fn ($record) => "{$record->cliente->nombre} {$record->cliente->apellido}")
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mascota.nombre')
                    ->label('Mascota')
                    ->searchable(),

                TextColumn::make('fecha_emision')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('total')
                    ->label('Total')
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('estado')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'pagada'    => 'success',
                        'pendiente' => 'warning',
                        'anulada'   => 'danger',
                        default     => 'gray',
                    })
                    ->sortable(),
            ])
            ->defaultSort('fecha_emision', 'desc')
            ->filters([
                SelectFilter::make('estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'pagada'    => 'Pagada',
                        'anulada'   => 'Anulada',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->modal(),
                EditAction::make()->modal(),
                Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->url(fn ($record) => route('facturas.pdf', $record))
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
