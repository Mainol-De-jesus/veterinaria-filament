<?php

namespace App\Filament\Resources\Vacunas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VacunasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('nombre')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('especie.nombre')
                    ->label('Especie')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('dosis')
                    ->label('Dosis')
                    ->formatStateUsing(fn ($record) =>
                        $record->dosis . ' ' . $record->unidad_medida
                    )
                    ->sortable(),

                TextColumn::make('edad_recomendada')
                    ->label('Edad (días)')
                    ->sortable(),

                TextColumn::make('intervalo_refuerzo_dias')
                    ->label('Refuerzo (días)')
                    ->sortable(),

                IconColumn::make('estado')
                    ->boolean()
                    ->label('Activa'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                ViewAction::make()->modal(),
                EditAction::make()->modal(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}