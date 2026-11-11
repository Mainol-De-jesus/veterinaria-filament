<?php

namespace App\Filament\Resources\Facturas;

use App\Filament\Resources\Facturas\Pages;
use App\Filament\Resources\Facturas\Schemas\FacturaForm;
use App\Filament\Resources\Facturas\Tables\FacturasTable;
use App\Models\Factura;
use BackedEnum;
use App\Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FacturaResource extends Resource
{
    protected static ?string $model = Factura::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    protected static string|\UnitEnum|null $navigationGroup = 'Facturación';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'numero_factura';

    protected static ?string $modelLabel = 'Factura';
    protected static ?string $pluralModelLabel = 'Facturas';

    public static function form(Schema $schema): Schema
    {
        return FacturaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return \App\Filament\Resources\Facturas\Schemas\FacturaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FacturasTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListFacturas::route('/'),
            'create' => Pages\CreateFactura::route('/create'),
            'view'   => Pages\ViewFactura::route('/{record}'),
            'edit'   => Pages\EditFactura::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['numero_factura'];
    }
}
