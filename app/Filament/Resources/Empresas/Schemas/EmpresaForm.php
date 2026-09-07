<?php

namespace App\Filament\Resources\Empresas\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmpresaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación y Datos Fiscales')
                    ->description('Información legal, comercial y fiscal de la empresa')
                    ->icon('heroicon-o-identification')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('nombre_comercial')
                                ->label('Nombre Comercial')
                                ->required()
                                ->maxLength(190)
                                ->placeholder('Ej: Veterinaria San Francisco'),

                            TextInput::make('razon_social')
                                ->label('Razón Social')
                                ->required()
                                ->maxLength(190)
                                ->placeholder('Ej: Servicios Veterinarios San Francisco SRL'),

                            TextInput::make('rnc')
                                ->label('RNC / Identificación Fiscal')
                                ->required()
                                ->unique('empresas', 'rnc', ignoreRecord: true)
                                ->maxLength(50)
                                ->placeholder('Ej: 131-99887-1'),
                        ]),

                        Grid::make(2)->schema([
                            TextInput::make('registro_mercantil')
                                ->label('Registro Mercantil')
                                ->maxLength(50)
                                ->placeholder('Ej: RM-45892-SD'),

                            TextInput::make('eslogan')
                                ->label('Eslogan o Lema')
                                ->maxLength(190)
                                ->placeholder('Ej: Cuidado, salud y bienestar para tus mascotas'),
                        ]),
                    ]),

                Section::make('Identidad de Marca y Logotipo')
                    ->description('Imagen corporativa que aparecerá en facturas, recetas y documentos oficiales')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logotipo de la Empresa')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('empresa-logos')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->helperText('Formatos recomendados: PNG, JPG, WEBP o SVG. Tamaño máximo: 5 MB. Se utilizará en la cabecera de reportes, carnets y facturas.'),
                    ]),

                Section::make('Contacto y Canales Digitales')
                    ->description('Medios de comunicación para clientes, proveedores y facturación')
                    ->icon('heroicon-o-phone')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('telefono')
                                ->label('Teléfono Principal')
                                ->tel()
                                ->required()
                                ->maxLength(30)
                                ->placeholder('(809) 567-8900'),

                            TextInput::make('telefono_secundario')
                                ->label('Teléfono Secundario')
                                ->tel()
                                ->maxLength(30)
                                ->placeholder('(809) 567-8901'),

                            TextInput::make('celular_whatsapp')
                                ->label('Celular / WhatsApp de Contacto')
                                ->tel()
                                ->maxLength(30)
                                ->placeholder('(829) 450-7788'),
                        ]),

                        Grid::make(3)->schema([
                            TextInput::make('correo')
                                ->label('Correo Principal')
                                ->email()
                                ->required()
                                ->maxLength(100)
                                ->placeholder('info@empresa.com'),

                            TextInput::make('correo_facturacion')
                                ->label('Correo de Facturación')
                                ->email()
                                ->maxLength(100)
                                ->placeholder('facturacion@empresa.com'),

                            TextInput::make('sitio_web')
                                ->label('Sitio Web')
                                ->url()
                                ->maxLength(190)
                                ->placeholder('https://www.empresa.com'),
                        ]),
                    ]),

                Section::make('Ubicación Física y Fiscal')
                    ->description('Dirección de la clínica para facturas fiscales y localización física')
                    ->icon('heroicon-o-map-pin')
                    ->schema([
                        Textarea::make('direccion')
                            ->label('Dirección Completa')
                            ->required()
                            ->rows(2)
                            ->placeholder('Calle, número, edificio, suite...'),

                        Grid::make(4)->schema([
                            TextInput::make('sector')
                                ->label('Sector / Barrio')
                                ->maxLength(100)
                                ->placeholder('Piantini'),

                            TextInput::make('ciudad')
                                ->label('Ciudad')
                                ->maxLength(100)
                                ->placeholder('Santo Domingo'),

                            TextInput::make('provincia')
                                ->label('Provincia / Estado')
                                ->maxLength(100)
                                ->placeholder('Distrito Nacional'),

                            TextInput::make('pais')
                                ->label('País')
                                ->default('República Dominicana')
                                ->required()
                                ->maxLength(100),
                        ]),

                        TextInput::make('codigo_postal')
                            ->label('Código Postal')
                            ->maxLength(20)
                            ->placeholder('10148'),
                    ]),

                Section::make('Configuración Fiscal, Moneda y Facturación')
                    ->description('Parámetros para la emisión de facturas y documentos de cobro')
                    ->icon('heroicon-o-currency-dollar')
                    ->schema([
                        Grid::make(4)->schema([
                            TextInput::make('moneda_simbolo')
                                ->label('Símbolo de Moneda')
                                ->default('RD$')
                                ->required()
                                ->maxLength(10),

                            TextInput::make('moneda_codigo')
                                ->label('Código ISO Moneda')
                                ->default('DOP')
                                ->required()
                                ->maxLength(10),

                            TextInput::make('impuesto_nombre')
                                ->label('Nombre del Impuesto')
                                ->default('ITBIS')
                                ->required()
                                ->maxLength(20)
                                ->placeholder('ITBIS, IVA, Tax...'),

                            TextInput::make('impuesto_porcentaje')
                                ->label('Tasa de Impuesto (%)')
                                ->numeric()
                                ->default(18.00)
                                ->step(0.01)
                                ->required()
                                ->suffix('%'),
                        ]),

                        Textarea::make('pie_factura')
                            ->label('Nota al Pie en Facturas')
                            ->rows(2)
                            ->placeholder('Mensaje de agradecimiento, términos, condiciones y políticas de garantía.'),
                    ]),

                Section::make('Horarios de Atención y Redes Sociales')
                    ->description('Disponibilidad de servicios y perfiles sociales')
                    ->icon('heroicon-o-clock')
                    ->schema([
                        TextInput::make('horario_atencion')
                            ->label('Horario de Atención')
                            ->placeholder('Ej: Lun a Vie 8:00 AM - 7:00 PM | Sáb 8:00 AM - 2:00 PM | Emergencias 24/7')
                            ->maxLength(190),

                        Grid::make(3)->schema([
                            TextInput::make('facebook')
                                ->label('Facebook')
                                ->url()
                                ->placeholder('https://facebook.com/empresa'),

                            TextInput::make('instagram')
                                ->label('Instagram')
                                ->url()
                                ->placeholder('https://instagram.com/empresa'),

                            TextInput::make('tiktok')
                                ->label('TikTok')
                                ->url()
                                ->placeholder('https://tiktok.com/@empresa'),
                        ]),

                        Toggle::make('activo')
                            ->label('Empresa Activa / Operativa')
                            ->default(true)
                            ->helperText('Define si esta empresa es la entidad activa emisora de comprobantes.'),
                    ]),
            ]);
    }
}
