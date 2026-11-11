<?php

namespace App\Filament\Resources\Vacunas;

use App\Filament\Resources\Vacunas\Pages\CreateVacuna;
use App\Filament\Resources\Vacunas\Pages\EditVacuna;
use App\Filament\Resources\Vacunas\Pages\ListVacunas;
use App\Filament\Resources\Vacunas\Pages\ViewVacuna;
use App\Filament\Resources\Vacunas\Schemas\VacunaForm;
use App\Filament\Resources\Vacunas\Schemas\VacunaInfolist;
use App\Filament\Resources\Vacunas\Tables\VacunasTable;
use App\Models\Vacuna;
use BackedEnum;
use App\Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VacunaResource extends Resource
{
    protected static ?string $model = Vacuna::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;
    protected static string|\UnitEnum|null $navigationGroup = 'Configuraciones';
    protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'nombre';

    protected static ?string $modelLabel = 'Vacuna';
    protected static ?string $pluralModelLabel = 'Vacunas';

    public static function form(Schema $schema): Schema
    {
        return VacunaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VacunaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VacunasTable::configure($table);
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
            'index' => ListVacunas::route('/'),
           // 'create' => CreateVacuna::route('/create'),
           // 'view' => ViewVacuna::route('/{record}'),
           // 'edit' => EditVacuna::route('/{record}/edit'),

        ];
    }
}
