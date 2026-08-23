<?php

namespace App\Filament\Resources\Cirugias;

use App\Filament\Resources\Cirugias\Pages\CreateCirugias;
use App\Filament\Resources\Cirugias\Pages\EditCirugias;
use App\Filament\Resources\Cirugias\Pages\ListCirugias;
use App\Filament\Resources\Cirugias\Pages\ViewCirugias;
use App\Filament\Resources\Cirugias\Schemas\CirugiasForm;
use App\Filament\Resources\Cirugias\Schemas\CirugiasInfolist;
use App\Filament\Resources\Cirugias\Tables\CirugiasTable;
use App\Models\Cirugia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CirugiasResource extends Resource
{
    protected static ?string $model = Cirugia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Clínica';
    protected static ?int $navigationSort = 5;
    protected static ?string $recordTitleAttribute = 'Cirugia';

    protected static ?string $modelLabel = 'Cirugía';
    protected static ?string $pluralModelLabel = 'Cirugías';

    public static function form(Schema $schema): Schema
    {
        return CirugiasForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CirugiasInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CirugiasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCirugias::route('/'),
           // 'create' => CreateCirugias::route('/create'),
            'view' => ViewCirugias::route('/{record}'),
            'edit' => EditCirugias::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
