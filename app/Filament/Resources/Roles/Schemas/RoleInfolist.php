<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class RoleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Información del Rol')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('name')
                            ->label('Nombre del Rol')
                            ->badge()
                            ->color('primary')
                            ->weight('bold'),

                        TextEntry::make('users_count')
                            ->label('Usuarios con este Rol')
                            ->state(fn ($record) => $record->users()->count() . ' usuario(s)'),

                        TextEntry::make('created_at')
                            ->label('Fecha de Creación')
                            ->dateTime('d/m/Y H:i'),
                    ]),
                ]),

            Section::make('Permisos Asignados')
                ->schema([
                    TextEntry::make('permissions.name')
                        ->label('')
                        ->badge()
                        ->color('success')
                        ->separator(', '),
                ]),
        ]);
    }
}
