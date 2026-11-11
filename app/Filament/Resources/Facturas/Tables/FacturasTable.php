<?php

namespace App\Filament\Resources\Facturas\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Schemas\Components\Grid;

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
                    ->label('Total Factura')
                    ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('monto_pagado')
                    ->label('Pagado')
                    ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                    ->color('success')
                    ->sortable(),

                TextColumn::make('saldo_pendiente')
                    ->label('Saldo Pendiente')
                    ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                    ->weight('bold')
                    ->color(fn ($state) => $state > 0 ? 'danger' : 'success')
                    ->sortable(),

                TextColumn::make('estado')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'pagada'    => 'success',
                        'parcial'   => 'warning',
                        'pendiente' => 'danger',
                        'anulada'   => 'gray',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pagada'    => '🟢 Pagada',
                        'parcial'   => '🟠 Parcial',
                        'pendiente' => '🟡 Pendiente',
                        'anulada'   => '🔴 Anulada',
                        default     => ucfirst($state),
                    })
                    ->sortable(),
            ])
            ->defaultSort('fecha_emision', 'desc')
            ->filters([
                SelectFilter::make('estado')
                    ->options([
                        'pendiente' => 'Pendientes (Sin Abonos)',
                        'parcial'   => 'Pagos Parciales',
                        'pagada'    => 'Pagadas Completas',
                        'anulada'   => 'Anuladas',
                    ]),
            ])
            ->recordActions([
                Action::make('registrar_pago')
                    ->label('Cobrar')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->authorize(fn ($record) => auth()->user()?->can('crear_pagos')
                        && $record->estado !== 'pagada'
                        && $record->estado !== 'anulada')
                    ->visible(fn ($record) => auth()->user()?->can('crear_pagos') && $record->estado !== 'pagada' && $record->estado !== 'anulada')
                    ->modalHeading(fn ($record) => "Registrar Cobro: {$record->numero_factura}")
                    ->modalDescription(fn ($record) => 'Cliente: '.$record->cliente?->nombre_completo.' | Total: RD$ '.number_format((float) $record->total, 2, '.', ',').' | Saldo Pendiente: RD$ '.number_format((float) $record->saldo_pendiente, 2, '.', ','))
                    ->modalSubmitActionLabel('Confirmar Cobro')
                    ->form([
                        Grid::make(2)->schema([
                            \Filament\Forms\Components\TextInput::make('monto')
                                ->label('Monto a Pagar (RD$)')
                                ->numeric()
                                ->prefix('RD$')
                                ->default(fn ($record) => $record->saldo_pendiente)
                                ->minValue(0.01)
                                ->maxValue(fn ($record) => $record->saldo_pendiente)
                                ->required(),

                            \Filament\Forms\Components\Select::make('metodo_pago')
                                ->label('Método de Pago')
                                ->options([
                                    'efectivo'        => '💵 Efectivo',
                                    'tarjeta_debito'  => '💳 Tarjeta de Débito',
                                    'tarjeta_credito' => '💳 Tarjeta de Crédito',
                                    'transferencia'   => '🏦 Transferencia Bancaria',
                                    'cheque'          => '📄 Cheque',
                                    'otro'            => '🔄 Otro',
                                ])
                                ->default('efectivo')
                                ->required(),
                        ]),

                        Grid::make(2)->schema([
                            \Filament\Forms\Components\TextInput::make('referencia')
                                ->label('Referencia / No. Autorización')
                                ->placeholder('No. de voucher, transferencia o depósito'),

                            \Filament\Forms\Components\TextInput::make('banco_origen')
                                ->label('Banco Emisor')
                                ->placeholder('Ej: Banreservas, Banco Popular...'),
                        ]),

                        \Filament\Forms\Components\DatePicker::make('fecha_pago')
                            ->label('Fecha del Pago')
                            ->default(now())
                            ->required(),

                        \Filament\Forms\Components\Textarea::make('observaciones')
                            ->label('Observaciones del Cobro')
                            ->placeholder('Anotaciones adicionales...')
                            ->maxLength(255),
                    ])
                    ->action(function ($record, array $data) {
                        $pago = $record->registrarPago(
                            monto: (float) $data['monto'],
                            metodoPago: $data['metodo_pago'],
                            referencia: $data['referencia'] ?? null,
                            bancoOrigen: $data['banco_origen'] ?? null,
                            observaciones: $data['observaciones'] ?? null,
                            userId: auth()->id(),
                            fechaPago: $data['fecha_pago'] ?? now()->toDateString()
                        );

                        \Filament\Notifications\Notification::make()
                            ->title('Pago Registrado')
                            ->success()
                            ->body('Recibo '.$pago->numero_pago.' generado por RD$ '.number_format((float) $pago->monto, 2, '.', ',').'. Saldo restante: RD$ '.number_format((float) $record->fresh()->saldo_pendiente, 2, '.', ',').'.')
                            ->send();
                    }),

                Action::make('anular')
                    ->label('Anular')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->authorize(fn ($record) => auth()->user()?->can('anular_facturas')
                        && $record->estado !== 'anulada')
                    ->visible(fn ($record) => auth()->user()?->can('anular_facturas') && $record->estado !== 'anulada')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['estado' => 'anulada']);

                        \Filament\Notifications\Notification::make()
                            ->title('Factura anulada')
                            ->success()
                            ->send();
                    }),

                ViewAction::make()->modal(),
                EditAction::make()->modal(),
                Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->authorize(fn ($record) => auth()->user()?->can('imprimir_facturas') ?? false)
                    ->visible(fn () => auth()->user()?->can('imprimir_facturas') ?? false)
                    ->url(fn ($record) => route('facturas.pdf', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}
