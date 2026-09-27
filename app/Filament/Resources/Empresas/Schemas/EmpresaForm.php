<?php

namespace App\Filament\Resources\Empresas\Schemas;

use App\Support\FormValidation;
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
                                ->minLength(9)
                                ->maxLength(11)
                                ->rule('digits_between:9,11')
                                ->extraInputAttributes([
                                    'inputmode' => 'numeric',
                                    'pattern'   => '[0-9]{9,11}',
                                ])
                                ->placeholder('131998871')
                                ->helperText('9 dígitos (empresas) u 11 dígitos (persona física), sin guiones.')
                                ->validationMessages([
                                    'digits_between' => 'El RNC debe contener entre 9 y 11 dígitos numéricos sin guiones.',
                                    'unique'         => 'Este RNC ya se encuentra registrado.',
                                    'required'       => 'El RNC es obligatorio.',
                                ])
                                ->dehydrateStateUsing(fn ($state) => filled($state) ? preg_replace('/\D/', '', (string) $state) : null),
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
                            FormValidation::telefono('telefono', 'Teléfono Principal', true, '8095678900'),

                            FormValidation::telefono('telefono_secundario', 'Teléfono Secundario', false, '8095678901'),

                            FormValidation::telefono('celular_whatsapp', 'Celular / WhatsApp de Contacto', false, '8294507788'),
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
                            ->maxLength(255)
                            ->rows(2)
                            ->placeholder('Calle, número, edificio, suite...'),

                        Grid::make(4)->schema([
                            FormValidation::soloLetras('sector', 'Sector / Barrio', false, 100, false, 'Piantini'),

                            FormValidation::soloLetras('ciudad', 'Ciudad', false, 100, false, 'Santo Domingo'),

                            FormValidation::soloLetras('provincia', 'Provincia / Estado', false, 100, false, 'Distrito Nacional'),

                            FormValidation::soloLetras('pais', 'País', true, 100, false, 'República Dominicana')
                                ->default('República Dominicana'),
                        ]),

                        TextInput::make('codigo_postal')
                            ->label('Código Postal')
                            ->maxLength(10)
                            ->regex('/^[0-9A-Za-z\-]+$/')
                            ->validationMessages([
                                'regex' => 'El código postal solo permite números, letras y guiones.',
                            ])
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
                                ->maxLength(5),

                            TextInput::make('moneda_codigo')
                                ->label('Código ISO Moneda')
                                ->default('DOP')
                                ->required()
                                ->maxLength(5)
                                ->regex('/^[A-Z]{3,5}$/')
                                ->dehydrateStateUsing(fn ($state) => strtoupper(trim((string) $state))),

                            FormValidation::soloLetras('impuesto_nombre', 'Nombre del Impuesto', true, 20, false, 'ITBIS')
                                ->default('ITBIS'),

                            TextInput::make('impuesto_porcentaje')
                                ->label('Tasa de Impuesto (%)')
                                ->numeric()
                                ->default(18.00)
                                ->minValue(0)
                                ->maxValue(100)
                                ->step(0.01)
                                ->required()
                                ->suffix('%'),
                        ]),

                        Textarea::make('pie_factura')
                            ->label('Nota al Pie en Facturas')
                            ->maxLength(500)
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
                                ->maxLength(190)
                                ->placeholder('https://facebook.com/empresa'),

                            TextInput::make('instagram')
                                ->label('Instagram')
                                ->url()
                                ->maxLength(190)
                                ->placeholder('https://instagram.com/empresa'),

                            TextInput::make('tiktok')
                                ->label('TikTok')
                                ->url()
                                ->maxLength(190)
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
