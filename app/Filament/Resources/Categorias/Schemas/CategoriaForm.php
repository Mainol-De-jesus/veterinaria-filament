<?php

namespace App\Filament\Resources\Categorias\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class CategoriaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Información de la Categoría')
                ->schema([
                    Grid::make(3)->schema([
                        TextInput::make('icono')
                            ->label('Ícono (emoji)')
                            ->placeholder('💊')
                            ->maxLength(10)
                            ->default('📦')
                            ->required()
                            ->helperText('Ingresa un emoji representativo.'),

                        TextInput::make('nombre')
                            ->label('Nombre')
                            ->required()
                            ->unique('categorias', 'nombre', ignoreRecord: true)
                            ->maxLength(100),

                        Select::make('color')
                            ->label('Color del Badge')
                            ->options([
                                'gray'    => '⬜ Gris',
                                'primary' => '🔵 Azul',
                                'success' => '🟢 Verde',
                                'warning' => '🟡 Amarillo',
                                'danger'  => '🔴 Rojo',
                                'info'    => '🩵 Celeste',
                            ])
                            ->default('gray')
                            ->required(),
                    ]),

                    Textarea::make('descripcion')
                        ->label('Descripción')
                        ->rows(3)
                        ->columnSpanFull(),

                    Toggle::make('activo')
                        ->label('Categoría activa')
                        ->default(true),
                ]),
        ]);
    }
}
