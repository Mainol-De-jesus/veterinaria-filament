<?php

namespace App\Filament\Resources\Empresas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EmpresasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular()
                    ->disk('public')
                    ->defaultImageUrl(url('/images/placeholder-clinic.png')),

                TextColumn::make('nombre_comercial')
                    ->label('Empresa')
                    ->description(fn ($record) => $record->eslogan)
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('rnc')
                    ->label('RNC')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('RNC copiado al portapapeles'),

                TextColumn::make('telefono')
                    ->label('Contacto')
                    ->description(fn ($record) => $record->celular_whatsapp ? "WA: {$record->celular_whatsapp}" : null)
                    ->searchable(),

                TextColumn::make('correo')
                    ->label('Correo')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('ciudad')
                    ->label('Ubicación')
                    ->formatStateUsing(fn ($record) => "{$record->ciudad}, {$record->pais}")
                    ->sortable(),

                TextColumn::make('impuesto_nombre')
                    ->label('Impuesto')
                    ->formatStateUsing(fn ($record) => "{$record->impuesto_nombre} ({$record->impuesto_porcentaje}%)")
                    ->badge()
                    ->color('info'),

                IconColumn::make('activo')
                    ->boolean()
                    ->label('Activa'),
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
