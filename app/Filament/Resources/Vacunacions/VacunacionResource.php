<?php

namespace App\Filament\Resources\Vacunacions;

use App\Filament\Resources\Vacunacions\Pages\CreateVacunacion;
use App\Filament\Resources\Vacunacions\Pages\EditVacunacion;
use App\Filament\Resources\Vacunacions\Pages\ListVacunacions;
use App\Filament\Resources\Vacunacions\Pages\ViewVacunacion;
use App\Filament\Resources\Vacunacions\Schemas\VacunacionForm;
use App\Filament\Resources\Vacunacions\Schemas\VacunacionInfolist;
use App\Filament\Resources\Vacunacions\Tables\VacunacionsTable;
use App\Models\Vacunacion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VacunacionResource extends Resource
{
    protected static ?string $model = Vacunacion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;
    protected static string|\UnitEnum|null $navigationGroup = 'Clínica';
    protected static ?int $navigationSort = 8;
    protected static ?string $recordTitleAttribute = 'Vacunacion';

    protected static ?string $modelLabel = 'Vacunación';
    protected static ?string $pluralModelLabel = 'Vacunaciones';

    public static function form(Schema $schema): Schema
    {
        return VacunacionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VacunacionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VacunacionsTable::configure($table);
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
            'index' => ListVacunacions::route('/'),
            'create' => CreateVacunacion::route('/create'),
            'view' => ViewVacunacion::route('/{record}'),
            'edit' => EditVacunacion::route('/{record}/edit'),
        ];
    }
}
