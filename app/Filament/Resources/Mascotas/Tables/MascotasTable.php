<?php

namespace App\Filament\Resources\Mascotas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MascotasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->label('Nombre')
                    ->searchable()
                    ->weight('bold')
                    ->sortable(),
                TextColumn::make('cliente.nombre_completo')
                    ->label('Propietario')
                    ->searchable(['nombre', 'apellido'])
                    ->sortable(),
                TextColumn::make('raza.especie.nombre')
                    ->label('Especie')
                    ->sortable(),
                TextColumn::make('raza.nombre')
                    ->label('Raza')
                    ->sortable(),
                TextColumn::make('sexo')
                    ->label('Sexo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'M' => 'info',
                        'H' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('color')
                    ->label('Color / Señas')
                    ->searchable(),
                TextColumn::make('fecha_nacimiento')
                    ->label('Fecha Nacimiento')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('peso')
                    ->label('Peso')
                    ->numeric(2)
                    ->suffix(' kg')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
