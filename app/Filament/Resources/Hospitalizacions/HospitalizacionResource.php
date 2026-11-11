<?php

namespace App\Filament\Resources\Hospitalizacions;

use App\Filament\Resources\Hospitalizacions\Pages\CreateHospitalizacion;
use App\Filament\Resources\Hospitalizacions\Pages\EditHospitalizacion;
use App\Filament\Resources\Hospitalizacions\Pages\ListHospitalizacions;
use App\Filament\Resources\Hospitalizacions\Pages\ViewHospitalizacion;
use App\Filament\Resources\Hospitalizacions\Schemas\HospitalizacionForm;
use App\Filament\Resources\Hospitalizacions\Schemas\HospitalizacionInfolist;
use App\Filament\Resources\Hospitalizacions\Tables\HospitalizacionsTable;
use App\Models\Hospitalizacion;
use BackedEnum;
use App\Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HospitalizacionResource extends Resource
{
    protected static ?string $model = Hospitalizacion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Clínica';
    protected static ?int $navigationSort = 4;
    protected static ?string $recordTitleAttribute = 'motivo_ingreso';

    protected static ?string $modelLabel = 'Hospitalización';
    protected static ?string $pluralModelLabel = 'Hospitalizaciones';

    public static function form(Schema $schema): Schema
    {
        return HospitalizacionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return HospitalizacionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HospitalizacionsTable::configure($table);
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
            'index' => ListHospitalizacions::route('/'),
            'view' => ViewHospitalizacion::route('/{record}'),
        ];
    }
}
