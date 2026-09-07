<?php

namespace App\Filament\Resources\Empresas\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmpresaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identidad Corporativa y Fiscal')
                    ->schema([
                        Grid::make(3)->schema([
                            ImageEntry::make('logo')
                                ->label('Logotipo')
                                ->disk('public')
                                ->circular(),

                            TextEntry::make('nombre_comercial')
                                ->label('Nombre Comercial')
                                ->weight('bold'),

                            TextEntry::make('razon_social')
                                ->label('Razón Social'),
                        ]),

                        Grid::make(3)->schema([
                            TextEntry::make('rnc')
                                ->label('RNC')
                                ->copyable(),

                            TextEntry::make('registro_mercantil')
                                ->label('Registro Mercantil')
                                ->placeholder('-'),

                            TextEntry::make('eslogan')
                                ->label('Eslogan')
                                ->placeholder('-'),
                        ]),
                    ]),

                Section::make('Canales de Contacto y Ubicación')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('telefono')
                                ->label('Teléfono Principal'),

                            TextEntry::make('telefono_secundario')
                                ->label('Teléfono Secundario')
                                ->placeholder('-'),

                            TextEntry::make('celular_whatsapp')
                                ->label('WhatsApp')
                                ->placeholder('-'),
                        ]),

                        Grid::make(3)->schema([
                            TextEntry::make('correo')
                                ->label('Correo Principal')
                                ->copyable(),

                            TextEntry::make('correo_facturacion')
                                ->label('Correo Facturación')
                                ->placeholder('-'),

                            TextEntry::make('sitio_web')
                                ->label('Sitio Web')
                                ->placeholder('-'),
                        ]),

                        TextEntry::make('direccion')
                            ->label('Dirección Completa')
                            ->columnSpanFull(),

                        Grid::make(4)->schema([
                            TextEntry::make('sector')->label('Sector')->placeholder('-'),
                            TextEntry::make('ciudad')->label('Ciudad')->placeholder('-'),
                            TextEntry::make('provincia')->label('Provincia')->placeholder('-'),
                            TextEntry::make('pais')->label('País'),
                        ]),
                    ]),

                Section::make('Facturación y Parámetros')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('moneda_simbolo')
                                ->label('Símbolo Moneda'),

                            TextEntry::make('moneda_codigo')
                                ->label('Código ISO'),

                            TextEntry::make('impuesto_nombre')
                                ->label('Impuesto')
                                ->formatStateUsing(fn ($record) => "{$record->impuesto_nombre} ({$record->impuesto_porcentaje}%)"),
                        ]),

                        TextEntry::make('pie_factura')
                            ->label('Nota al Pie de Facturas')
                            ->columnSpanFull()
                            ->placeholder('-'),

                        TextEntry::make('horario_atencion')
                            ->label('Horarios de Atención')
                            ->columnSpanFull()
                            ->placeholder('-'),

                        IconEntry::make('activo')
                            ->label('Empresa Activa')
                            ->boolean(),
                    ]),
            ]);
    }
}
