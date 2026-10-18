<?php

namespace App\Filament\Resources\Proveedores\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class ProveedoresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('rnc_cedula')
                    ->label('RNC / Cédula')
                    ->searchable()
                    ->sortable()
                    ->fontFamily('mono')
                    ->placeholder('N/A'),

                TextColumn::make('nombre_razon_social')
                    ->label('Razón Social / Proveedor')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('nombre_contacto')
                    ->label('Contacto')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('telefono')
                    ->label('Teléfono')
                    ->searchable()
                    ->icon('heroicon-m-phone'),

                TextColumn::make('email')
                    ->label('Correo Electrónico')
                    ->searchable()
                    ->icon('heroicon-m-envelope')
                    ->toggleable(),

                TextColumn::make('compras_count')
                    ->label('Compras')
                    ->counts('compras')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                IconColumn::make('activo')
                    ->label('Estado')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('activo')
                    ->label('Disponibilidad')
                    ->trueLabel('Solo activos')
                    ->falseLabel('Solo inactivos'),
            ])
            ->actions([
                ViewAction::make()->modal(),
                EditAction::make()->modal(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
