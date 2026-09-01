<?php

namespace App\Filament\Resources\Consultas;

use App\Filament\Resources\Consultas\Pages\CreateConsulta;
use App\Filament\Resources\Consultas\Pages\EditConsulta;
use App\Filament\Resources\Consultas\Pages\ListConsultas;
use App\Filament\Resources\Consultas\Pages\ViewConsulta;
use App\Filament\Resources\Consultas\Schemas\ConsultaForm;
use App\Filament\Resources\Consultas\Schemas\ConsultaInfolist;
use App\Filament\Resources\Consultas\Tables\ConsultasTable;
use App\Filament\Resources\Consultas\RelationManagers\ArchivosRelationManager;
use App\Filament\Resources\Consultas\RelationManagers\EvolucionesRelationManager;
use App\Filament\Resources\Consultas\RelationManagers\RecetasRelationManager;
use App\Models\Consulta;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ConsultaResource extends Resource
{
    protected static ?string $model = Consulta::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static ?string $navigationLabel = 'Consultas';
    protected static ?string $modelLabel = 'Consulta clínica';
    protected static ?string $pluralModelLabel = 'Consultas clínicas';
    protected static string|\UnitEnum|null $navigationGroup = 'Clínica';
    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'id_consulta';

    public static function getGloballySearchableAttributes(): array
    {
        return ['id_consulta', 'mascota.nombre', 'diagnostico_definitivo', 'diagnostico_presuntivo'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Mascota'     => $record->mascota?->nombre ?? 'N/A',
            'Veterinario' => $record->veterinario?->nombre ?? 'N/A',
            'Diagnóstico' => $record->diagnostico_definitivo ?? $record->diagnostico_presuntivo ?? 'Sin diagnóstico',
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return ConsultaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ConsultaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConsultasTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListConsultas::route('/'),
            'create' => CreateConsulta::route('/create'),
            'view' => ViewConsulta::route('/{record}'),
            'edit' => EditConsulta::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getRelations(): array
    {
        return [
            RecetasRelationManager::class,
            EvolucionesRelationManager::class,
            ArchivosRelationManager::class,
        ];
    }
}