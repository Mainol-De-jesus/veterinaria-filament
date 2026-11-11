<?php

namespace App\Filament\Resources\Productos\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ProductoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Ficha del Producto')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('codigo')->label('Código'),
                        TextEntry::make('nombre')->label('Nombre'),
                        TextEntry::make('categoria.nombre')
                            ->badge()
                            ->color(fn ($record) => $record->categoria?->color ?? 'gray')
                            ->formatStateUsing(fn ($state, $record) =>
                                ($record->categoria?->icono ?? '') . ' ' . $state
                            )
                            ->label('Categoría'),
                    ]),
                    Grid::make(4)->schema([
                        TextEntry::make('stock_actual')->label('Stock Actual'),
                        TextEntry::make('stock_minimo')->label('Stock Mínimo'),
                        TextEntry::make('precio_venta')
                            ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                            ->label('Precio'),
                        IconEntry::make('activo')->boolean()->label('Activo'),
                    ]),
                    Grid::make(2)->schema([
                        TextEntry::make('lote')->label('Lote'),
                        TextEntry::make('fecha_vencimiento')->date('d/m/Y')->label('Vencimiento'),
                    ]),
                    TextEntry::make('descripcion')->columnSpanFull()->label('Descripción'),
                ]),
        ]);
    }
}
