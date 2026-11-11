<?php

namespace App\Filament\Resources\Compras;

use App\Filament\Resources\Compras\Pages;
use App\Filament\Resources\Compras\Schemas\CompraForm;
use App\Filament\Resources\Compras\Tables\ComprasTable;
use App\Models\Compra;
use BackedEnum;
use App\Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CompraResource extends Resource
{
    protected static ?string $model = Compra::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;
    protected static string|\UnitEnum|null $navigationGroup = 'Inventario';
    protected static ?int $navigationSort = 4;
    protected static ?string $recordTitleAttribute = 'numero_compra';

    protected static ?string $modelLabel = 'Compra / Ingreso';
    protected static ?string $pluralModelLabel = 'Compras & Órdenes';

    public static function form(Schema $schema): Schema
    {
        return CompraForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ComprasTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCompras::route('/'),
            'create' => Pages\CreateCompra::route('/create'),
            'view'   => Pages\ViewCompra::route('/{record}'),
            'edit'   => Pages\EditCompra::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['numero_compra', 'numero_factura_proveedor', 'proveedor.nombre_razon_social'];
    }
}
