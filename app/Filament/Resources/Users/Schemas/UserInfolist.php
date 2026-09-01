<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ficha del Usuario')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('name')
                                ->label('Nombre Completo')
                                ->weight('bold'),

                            TextEntry::make('email')
                                ->label('Correo Electrónico'),

                            TextEntry::make('roles.name')
                                ->label('Roles Asignados')
                                ->badge()
                                ->color(fn ($state) => match ($state) {
                                    'Administrador'          => 'danger',
                                    'Veterinario'            => 'primary',
                                    'Recepcionista'          => 'info',
                                    'Farmacéutico / Cajero'  => 'warning',
                                    default                  => 'gray',
                                }),
                        ]),

                        Grid::make(2)->schema([
                            TextEntry::make('created_at')
                                ->label('Fecha de Creación')
                                ->dateTime('d/m/Y H:i'),

                            TextEntry::make('email_verified_at')
                                ->label('Email Verificado')
                                ->dateTime('d/m/Y H:i')
                                ->placeholder('No verificado'),
                        ]),
                    ]),
            ]);
    }
}
