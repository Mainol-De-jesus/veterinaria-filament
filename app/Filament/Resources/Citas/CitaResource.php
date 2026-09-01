<?php

namespace App\Filament\Resources\Citas;

use App\Filament\Resources\Citas\Pages;
use App\Filament\Resources\Citas\Schemas\CitaForm;
use App\Filament\Resources\Citas\Schemas\CitaInfolist;
use App\Filament\Resources\Citas\Tables\CitasTable;
use App\Models\Cita;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;


class CitaResource extends Resource
{
    protected static ?string $model = Cita::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;
    protected static string|\UnitEnum|null $navigationGroup = 'Clínica';
    protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'motivo';

    public static function getGloballySearchableAttributes(): array
    {
        return ['motivo', 'estado', 'mascota.nombre', 'cliente.nombre'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Mascota' => $record->mascota?->nombre ?? 'N/A',
            'Fecha'   => $record->fecha_cita ? \Carbon\Carbon::parse($record->fecha_cita)->format('d/m/Y') : 'N/A',
            'Estado'  => ucfirst($record->estado),
        ];
    }

    protected static ?string $modelLabel = 'Cita';
    protected static ?string $pluralModelLabel = 'Citas';

    public static function form(Schema $schema): Schema
    {
        return CitaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CitaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CitasTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCitas::route('/'),
            'create' => Pages\CreateCita::route('/create'),
            'view'   => Pages\ViewCita::route('/{record}'),
            'edit'   => Pages\EditCita::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}

