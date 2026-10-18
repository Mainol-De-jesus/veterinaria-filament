<?php

namespace App\Filament\Resources\Proveedores\Schemas;

use App\Support\FormValidation;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ProveedorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([
                Section::make('Información Comercial del Proveedor')
                    ->description('Datos de identificación jurídica, razón social y contacto.')
                    ->icon('heroicon-o-building-office-2')
                    ->columnSpan(7)
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('rnc_cedula')
                                ->label('RNC / Cédula')
                                ->maxLength(25)
                                ->placeholder('Ej: 131-99887-1')
                                ->unique('proveedores', 'rnc_cedula', ignoreRecord: true),

                            TextInput::make('nombre_razon_social')
                                ->label('Razón Social / Empresa')
                                ->required()
                                ->maxLength(150)
                                ->placeholder('Ej: Laboratorios Farmavet Dominicana SRL'),
                        ]),

                        Grid::make(2)->schema([
                            TextInput::make('nombre_contacto')
                                ->label('Persona de Contacto')
                                ->maxLength(100)
                                ->placeholder('Ej: Lic. Roberto Gómez'),

                            TextInput::make('telefono')
                                ->label('Teléfono Principal')
                                ->tel()
                                ->maxLength(25)
                                ->placeholder('Ej: (809) 567-1122'),
                        ]),

                        Grid::make(2)->schema([
                            TextInput::make('email')
                                ->label('Correo Electrónico')
                                ->email()
                                ->maxLength(100)
                                ->placeholder('Ej: ventas@farmavet.com'),

                            TextInput::make('sitio_web')
                                ->label('Sitio Web / Portal')
                                ->url()
                                ->maxLength(150)
                                ->placeholder('https://www.farmavet.com'),
                        ]),

                        Textarea::make('direccion')
                            ->label('Dirección Fiscal / Almacén')
                            ->maxLength(500)
                            ->rows(3)
                            ->placeholder('Ej: Av. Luperón #45, Zona Industrial de Herrera, Santo Domingo'),
                    ]),

                Section::make('Estado y Notas')
                    ->description('Control de vigencia comercial y notas internas.')
                    ->icon('heroicon-o-information-circle')
                    ->columnSpan(5)
                    ->schema([
                        Toggle::make('activo')
                            ->label('Proveedor Activo')
                            ->helperText('Habilite o deshabilite transacciones con este suplidor.')
                            ->default(true),

                        Textarea::make('observaciones')
                            ->label('Condiciones Comerciales / Notas')
                            ->placeholder('Ej: Descuento comercial de 10% a 30 días, contacto de emergencias...')
                            ->maxLength(1000)
                            ->rows(5),
                    ]),
            ]);
    }
}
