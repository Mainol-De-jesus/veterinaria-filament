<?php

namespace App\Filament\Resources\Hospitalizacions\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;

class HospitalizacionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                /*
                |--------------------------------------------------------------------------
                | Información General
                |--------------------------------------------------------------------------
                */

                Section::make('Información General')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('mascota.nombre')
                            ->label('Mascota'),

                        TextEntry::make('cliente.nombre')
                            ->label('Propietario'),

                        TextEntry::make('empleado.nombre')
                            ->label('Veterinario'),

                        TextEntry::make('estado')
                            ->badge()
                            ->color(fn (string $state) => match ($state) {
                                'activa' => 'warning',
                                'alta' => 'success',
                                'cancelada' => 'danger',
                                default => 'gray',
                            }),

                        TextEntry::make('tipo')
                            ->badge()
                            ->color('info'),
                    ])
                    ->columns(1),

                /*
                |--------------------------------------------------------------------------
                | Fechas
                |--------------------------------------------------------------------------
                */

                Section::make('Fechas')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('fecha_ingreso')
                            ->dateTime(),

                        TextEntry::make('fecha_alta')
                            ->dateTime(),
                    ])
                    ->columns(1),

                /*
                |--------------------------------------------------------------------------
                | Detalles Clínicos
                |--------------------------------------------------------------------------
                */

                Section::make('Detalles Clínicos')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('motivo_ingreso'),

                        TextEntry::make('diagnostico'),

                        TextEntry::make('tratamiento'),
                    ])
                    ->columns(1),

                /*
                |--------------------------------------------------------------------------
                | Signos Vitales
                |--------------------------------------------------------------------------
                */

                Section::make('Signos Vitales y Ubicación')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('peso_ingreso')
                            ->suffix(' kg'),

                        TextEntry::make('temperatura_ingreso')
                            ->suffix(' °C'),

                        TextEntry::make('sala'),
                        TextEntry::make('jaula'),
                    ])
                    ->columns(4),

                /*
                |--------------------------------------------------------------------------
                | Costos
                |--------------------------------------------------------------------------
                */

                Section::make('Costos')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('costo_estimado')
                            ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ',')),

                        TextEntry::make('costo_final')
                            ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ',')),

                        TextEntry::make('autorizacion_firmada')
                            ->label('Autorización Firmada')
                            ->badge()
                            ->color(fn ($state) => $state ? 'success' : 'danger')
                            ->formatStateUsing(fn ($state) => $state ? 'Sí' : 'No'),
                    ])
                    ->columns(3),
            ]);
    }
}
