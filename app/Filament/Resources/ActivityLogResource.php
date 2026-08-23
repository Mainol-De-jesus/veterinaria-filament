<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Infolists;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static string|\UnitEnum|null $navigationGroup = 'Seguridad';
    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Registro de Actividad';
    protected static ?string $pluralModelLabel = 'Bitácora de Actividades';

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
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha / Hora')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Usuario')
                    ->sortable()
                    ->searchable()
                    ->default('Sistema'),

                Tables\Columns\TextColumn::make('action')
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

                Tables\Columns\TextColumn::make('model_type')
                    ->label('Modelo Afectado')
                    ->formatStateUsing(fn (string $state): string => class_basename($state))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('model_id')
                    ->label('ID del Registro')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('changes')
                    ->label('Detalle de Cambios')
                    ->limit(60)
                    ->formatStateUsing(fn ($state): string => is_array($state) ? json_encode($state, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : ($state ?? '-')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('action')
                    ->label('Tipo de Acción')
                    ->options([
                        'created' => 'Creados',
                        'updated' => 'Actualizados',
                        'deleted' => 'Eliminados',
                    ]),

                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Usuario')
                    ->relationship('user', 'name'),
            ])
            ->recordActions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Infolists\Components\Section::make('Información del Evento')
                ->schema([
                    Infolists\Components\Grid::make(3)->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Fecha y Hora')
                            ->dateTime('d/m/Y H:i:s'),

                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Usuario Responsable')
                            ->default('Sistema'),

                        Infolists\Components\TextEntry::make('action')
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

                    Infolists\Components\Grid::make(2)->schema([
                        Infolists\Components\TextEntry::make('model_type')
                            ->label('Modelo Afectado')
                            ->formatStateUsing(fn (string $state): string => class_basename($state)),

                        Infolists\Components\TextEntry::make('model_id')
                            ->label('ID del Registro'),
                    ]),
                ]),

            Infolists\Components\Section::make('Detalle de Cambios')
                ->schema([
                    Infolists\Components\TextEntry::make('changes')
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
