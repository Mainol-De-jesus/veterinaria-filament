<?php

namespace App\Filament\Resources\MovimientosInventario;

use App\Filament\Resources\MovimientosInventario\Pages;
use App\Filament\Resources\MovimientosInventario\Tables\MovimientosInventarioTable;
use App\Models\MovimientoInventario;
use BackedEnum;
use App\Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MovimientoInventarioResource extends Resource
{
    protected static ?string $model = MovimientoInventario::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;
    protected static string|\UnitEnum|null $navigationGroup = 'Inventario';
    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'Kardex / Movimiento';
    protected static ?string $pluralModelLabel = 'Kardex & Movimientos';

    public static function table(Table $table): Table
    {
        return MovimientosInventarioTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMovimientosInventario::route('/'),
        ];
    }
}
