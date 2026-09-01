<?php

namespace App\Filament\Resources\Mascotas;

use App\Filament\Resources\Mascotas\Pages\CreateMascota;
use App\Filament\Resources\Mascotas\Pages\EditMascota;
use App\Filament\Resources\Mascotas\Pages\ListMascotas;
use App\Filament\Resources\Mascotas\Pages\ViewMascota;
use App\Filament\Resources\Mascotas\Schemas\MascotaForm;
use App\Filament\Resources\Mascotas\Schemas\MascotaInfolist;
use App\Filament\Resources\Mascotas\Tables\MascotasTable;
use App\Models\Mascota;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

use App\Filament\Resources\Mascotas\RelationManagers\ConsultasRelationManager;
use App\Filament\Resources\Mascotas\RelationManagers\VacunacionesRelationManager;
use App\Filament\Resources\Mascotas\RelationManagers\HospitalizacionesRelationManager;
use App\Filament\Resources\Mascotas\RelationManagers\CirugiasRelationManager;

class MascotaResource extends Resource
{
    protected static ?string $model = Mascota::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;
    protected static string|\UnitEnum|null $navigationGroup = 'Clínica';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'nombre';

    public static function getGloballySearchableAttributes(): array
    {
        return ['nombre', 'color', 'cliente.nombre', 'cliente.cedula'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Propietario' => $record->cliente ? "{$record->cliente->nombre} {$record->cliente->apellido}" : 'N/A',
            'Especie'     => $record->raza?->especie?->nombre ?? 'N/A',
        ];
    }

    protected static ?string $modelLabel = 'Mascota';
    protected static ?string $pluralModelLabel = 'Mascotas';

    public static function form(Schema $schema): Schema
    {
        return MascotaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MascotaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MascotasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ConsultasRelationManager::class,
            VacunacionesRelationManager::class,
            HospitalizacionesRelationManager::class,
            CirugiasRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMascotas::route('/'),
            'create' => CreateMascota::route('/create'),
            'view' => ViewMascota::route('/{record}'),
            'edit' => EditMascota::route('/{record}/edit'),
        ];
    }
}
