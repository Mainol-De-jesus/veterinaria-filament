<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use App\Models\ActivityLog;
use BackedEnum;
use App\Filament\Resources\Resource;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static string|\UnitEnum|null $navigationGroup = 'Seguridad';
    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Registro de Actividad';
    protected static ?string $pluralModelLabel = 'Bitácora de Actividades';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('ver_bitacora') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha / Hora')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->sortable()
                    ->searchable()
                    ->default('Sistema'),

                TextColumn::make('action')
                    ->label('Acción')
                    ->badge()
                    ->color(fn (string $state): string => match (strtolower($state)) {
                        'created'  => 'success',
                        'updated'  => 'info',
                        'deleted'  => 'danger',
                        default    => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match (strtolower($state)) {
                        'created'  => 'Creado',
                        'updated'  => 'Actualizado',
                        'deleted'  => 'Eliminado',
                        default    => ucfirst($state),
                    }),

                TextColumn::make('model_type')
                    ->label('Modelo Afectado')
                    ->formatStateUsing(fn (string $state): string => class_basename($state))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('model_id')
                    ->label('ID del Registro')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('changes')
                    ->label('Detalle de Cambios')
                    ->limit(60)
                    ->formatStateUsing(fn ($state): string => is_array($state) ? json_encode($state, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : ($state ?? '-')),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->label('Tipo de Acción')
                    ->options([
                        'created' => 'Creados',
                        'updated' => 'Actualizados',
                        'deleted' => 'Eliminados',
                    ]),

                SelectFilter::make('user_id')
                    ->label('Usuario')
                    ->relationship('user', 'name'),
            ])
            ->recordActions([
                ViewAction::make()->modal(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Información del Evento')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('created_at')
                            ->label('Fecha y Hora')
                            ->dateTime('d/m/Y H:i:s'),

                        TextEntry::make('user.name')
                            ->label('Usuario Responsable')
                            ->default('Sistema'),

                        TextEntry::make('action')
                            ->label('Acción Realizada')
                            ->badge()
                            ->color(fn (string $state): string => match (strtolower($state)) {
                                'created'  => 'success',
                                'updated'  => 'info',
                                'deleted'  => 'danger',
                                default    => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match (strtolower($state)) {
                                'created'  => 'Creado',
                                'updated'  => 'Actualizado',
                                'deleted'  => 'Eliminado',
                                default    => ucfirst($state),
                            }),
                    ]),

                    Grid::make(2)->schema([
                        TextEntry::make('model_type')
                            ->label('Modelo Afectado')
                            ->formatStateUsing(fn (string $state): string => class_basename($state)),

                        TextEntry::make('model_id')
                            ->label('ID del Registro'),
                    ]),
                ]),

            Section::make('Detalle de Cambios')
                ->schema([
                    TextEntry::make('changes')
                        ->label('Campos Modificados')
                        ->columnSpanFull()
                        ->formatStateUsing(function ($state): string {
                            if (!$state) return 'Sin detalle de cambios.';
                            $data = is_array($state) ? $state : json_decode($state, true);
                            if (!$data) return 'Sin detalle de cambios.';

                            $lines = [];
                            foreach ($data as $field => $value) {
                                if (is_array($value) && isset($value['old'], $value['new'])) {
                                    $lines[] = "• {$field}: '{$value['old']}' → '{$value['new']}'";
                                } else {
                                    $v = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;
                                    $lines[] = "• {$field}: {$v}";
                                }
                            }
                            return implode("\n", $lines);
                        }),
                ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
            'view'  => Pages\ViewActivityLog::route('/{record}'),
        ];
    }
}
