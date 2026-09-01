<?php

namespace App\Filament\Resources\Categorias\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class CategoriaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detalle de Categoría')
                ->schema([
                    Grid::make(4)->schema([
                        TextEntry::make('icono')
                            ->label('Ícono'),

                        TextEntry::make('nombre')
                            ->label('Nombre')
                            ->weight('bold'),

                        TextEntry::make('color')
                            ->label('Color')
                            ->badge(),

                        IconEntry::make('activo')
                            ->boolean()
                            ->label('Activa'),
                    ]),

                    TextEntry::make('descripcion')
                        ->label('Descripción')
                        ->columnSpanFull(),

                    TextEntry::make('productos_count')
                        ->label('Total de Productos')
                        ->state(fn ($record) => $record->productos()->count() . ' productos registrados'),
                ]),
        ]);
    }
}
