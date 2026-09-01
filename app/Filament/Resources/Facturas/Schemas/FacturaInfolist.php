<?php

namespace App\Filament\Resources\Facturas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class FacturaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([
                Section::make('Información General')
                    ->icon('heroicon-o-document-text')
                    ->columnSpan(7)
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('numero_factura')
                                ->label('Número de Factura')
                                ->weight('bold'),

                            TextEntry::make('fecha_emision')
                                ->label('Fecha de Emisión')
                                ->date('d/m/Y'),
                        ]),
                        Grid::make(2)->schema([
                            TextEntry::make('cliente.nombre')
                                ->label('Cliente')
                                ->formatStateUsing(fn ($record) => "{$record->cliente?->nombre} {$record->cliente?->apellido}"),

                            TextEntry::make('mascota.nombre')
                                ->label('Paciente / Mascota')
                                ->placeholder('N/A'),
                        ]),
                    ]),

                Section::make('Estado y Liquidación')
                    ->icon('heroicon-o-banknotes')
                    ->columnSpan(5)
                    ->schema([
                        TextEntry::make('estado')
                            ->label('Estado')
                            ->badge()
                            ->color(fn ($state) => match ($state) {
                                'pagada'    => 'success',
                                'pendiente' => 'warning',
                                'anulada'   => 'danger',
                                default     => 'gray',
                            }),

                        Grid::make(2)->schema([
                            TextEntry::make('subtotal')
                                ->label('Subtotal')
                                ->money('USD'),

                            TextEntry::make('impuesto')
                                ->label('Impuesto')
                                ->suffix('%'),
                        ]),

                        TextEntry::make('total')
                            ->label('TOTAL FACTURADO')
                            ->money('USD')
                            ->weight('bold')
                            ->size(TextEntry\TextEntrySize::Large),
                    ]),

                Section::make('Ítems Facturados')
                    ->icon('heroicon-o-shopping-cart')
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('detalles')
                            ->label('')
                            ->columns(4)
                            ->schema([
                                TextEntry::make('concepto')->label('Concepto / Medicamento')->columnSpan(2),
                                TextEntry::make('cantidad')->label('Cantidad'),
                                TextEntry::make('precio_unitario')->label('Precio Unit.')->money('USD'),
                                TextEntry::make('subtotal')->label('Subtotal')->money('USD')->weight('bold'),
                            ]),
                    ]),

                Section::make('Observaciones')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('observaciones')
                            ->label('')
                            ->placeholder('Sin observaciones adicionales.'),
                    ]),
            ]);
    }
}
