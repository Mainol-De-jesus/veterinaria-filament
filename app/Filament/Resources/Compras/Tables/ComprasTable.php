<?php

namespace App\Filament\Resources\Compras\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;

class ComprasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero_compra')
                    ->label('No. Compra')
                    ->searchable()
                    ->sortable()
                    ->fontFamily('mono')
                    ->weight('bold'),

                TextColumn::make('numero_factura_proveedor')
                    ->label('Factura / BCF')
                    ->searchable()
                    ->placeholder('N/A')
                    ->toggleable(),

                TextColumn::make('proveedor.nombre_razon_social')
                    ->label('Proveedor')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('fecha_compra')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('estado')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'recibida'  => 'success',
                        'pendiente' => 'warning',
                        'anulada'   => 'danger',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'recibida'  => '🟢 Recibida',
                        'pendiente' => '🟡 Pendiente',
                        'anulada'   => '🔴 Anulada',
                        default     => ucfirst($state),
                    })
                    ->sortable(),

                TextColumn::make('metodo_pago')
                    ->label('Pago')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'efectivo'      => '💵 Efectivo',
                        'transferencia' => '🏦 Transf.',
                        'credito'       => '⏳ Crédito',
                        'cheque'        => '📄 Cheque',
                        default         => ucfirst($state),
                    })
                    ->toggleable(),

                TextColumn::make('empleado.nombre_completo')
                    ->label('Receptor')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id_compra', 'desc')
            ->filters([
                SelectFilter::make('estado')
                    ->label('Estado de la Compra')
                    ->options([
                        'recibida'  => 'Recibidas',
                        'pendiente' => 'Pendientes',
                        'anulada'   => 'Anuladas',
                    ]),

                SelectFilter::make('id_proveedor')
                    ->label('Proveedor')
                    ->relationship('proveedor', 'nombre_razon_social')
                    ->searchable()
                    ->preload(),

                Filter::make('fecha_compra')
                    ->form([
                        DatePicker::make('desde')->label('Desde'),
                        DatePicker::make('hasta')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['desde'], fn ($q, $date) => $q->whereDate('fecha_compra', '>=', $date))
                            ->when($data['hasta'], fn ($q, $date) => $q->whereDate('fecha_compra', '<=', $date));
                    }),
            ])
            ->actions([
                ViewAction::make(),

                // ACCIÓN: RECIBIR COMPRA (INGRESAR STOCK)
                Action::make('recibir_compra')
                    ->label('Recibir Stock')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize(fn ($record) => auth()->user()?->can('editar_compras')
                        && $record->estado === 'pendiente')
                    ->visible(fn ($record) => auth()->user()?->can('editar_compras') && $record->estado === 'pendiente')
                    ->requiresConfirmation()
                    ->modalHeading('¿Recibir Orden de Compra?')
                    ->modalDescription('Al confirmar, se incrementarán automáticamente las existencias de todos los artículos en inventario y se registrarán en el Kardex.')
                    ->modalSubmitActionLabel('Sí, Recibir e Ingresar Stock')
                    ->action(function ($record) {
                        $record->estado = 'recibida';
                        $record->save();
                        $record->procesarIngresoStock();

                        Notification::make()
                            ->title('Compra Recibida')
                            ->success()
                            ->body("Se ingresó el stock correspondiente a la compra {$record->numero_compra} exitosamente.")
                            ->send();
                    }),

                // ACCIÓN: ANULAR COMPRA (REVERTIR STOCK)
                Action::make('anular_compra')
                    ->label('Anular')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->authorize(fn ($record) => auth()->user()?->can('anular_compras')
                        && $record->estado !== 'anulada')
                    ->visible(fn ($record) => auth()->user()?->can('anular_compras') && $record->estado !== 'anulada')
                    ->requiresConfirmation()
                    ->modalHeading('¿Anular Compra?')
                    ->modalDescription('Si la compra ya había sido recibida, se descontarán las unidades del inventario y se asentará el ajuste de salida en el Kardex.')
                    ->modalSubmitActionLabel('Sí, Anular Compra')
                    ->action(function ($record) {
                        if ($record->estado === 'recibida') {
                            $record->revertirStock();
                        }
                        $record->estado = 'anulada';
                        $record->save();

                        Notification::make()
                            ->title('Compra Anulada')
                            ->warning()
                            ->body("La compra {$record->numero_compra} fue anulada y el inventario actualizado.")
                            ->send();
                    }),

                EditAction::make()
                    ->visible(fn ($record) => $record->estado !== 'anulada'),
            ]);
    }
}
