<?php

namespace App\Filament\Resources\Mascotas\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Actions;

class HospitalizacionesRelationManager extends RelationManager
{
    protected static string $relationship = 'hospitalizaciones';
    protected static ?string $title = 'Historial de Hospitalización';
    protected static ?string $modelLabel = 'Hospitalización';
    protected static ?string $pluralModelLabel = 'Hospitalizaciones';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('id_cliente')
                ->relationship('cliente', 'nombre')
                ->default(fn ($livewire) => $livewire->getOwnerRecord()->id_cliente)
                ->disabled()
                ->dehydrated()
                ->required()
                ->label('Responsable'),

            Forms\Components\Select::make('id_empleado')
                ->relationship('empleado', 'nombre')
                ->required()
                ->label('Veterinario a Cargo'),

            Forms\Components\DateTimePicker::make('fecha_ingreso')
                ->default(now())
                ->required()
                ->seconds(false)
                ->label('Fecha de Ingreso'),

            Forms\Components\DateTimePicker::make('fecha_alta')
                ->seconds(false)
                ->label('Fecha de Alta'),

            Forms\Components\Select::make('estado')
                ->options([
                    'activa' => 'Activa',
                    'alta' => 'Alta',
                    'cancelada' => 'Cancelada',
                ])
                ->default('activa')
                ->required()
                ->label('Estado'),

            Forms\Components\Select::make('tipo')
                ->options([
                    'observacion' => 'Observación',
                    'postquirurgica' => 'Postquirúrgica',
                    'cuidados_intensivos' => 'Cuidados Intensivos',
                ])
                ->required()
                ->label('Tipo de Internamiento'),

            \App\Support\FormValidation::peso('peso_ingreso', 'Peso al ingresar', false, 999.00),

            \App\Support\FormValidation::temperatura('temperatura_ingreso', 'Temp. al ingresar', false),

            Forms\Components\TextInput::make('sala')
                ->maxLength(50)
                ->placeholder('Ej: Sala General, UCI')
                ->label('Sala'),

            Forms\Components\TextInput::make('jaula')
                ->maxLength(50)
                ->placeholder('Ej: Jaula 04')
                ->label('Jaula'),

            Forms\Components\Textarea::make('motivo_ingreso')
                ->required()
                ->maxLength(2000)
                ->rows(3)
                ->columnSpanFull()
                ->label('Motivo de Ingreso'),

            Forms\Components\Textarea::make('diagnostico')
                ->maxLength(2000)
                ->rows(2)
                ->columnSpanFull()
                ->label('Diagnóstico'),

            Forms\Components\Textarea::make('tratamiento')
                ->maxLength(2000)
                ->rows(2)
                ->columnSpanFull()
                ->label('Tratamiento Indicado'),

            \App\Support\FormValidation::moneda('costo_estimado', 'Costo Estimado', false, 0.00, 999999.99),

            \App\Support\FormValidation::moneda('costo_final', 'Costo Final', false, 0.00, 999999.99),

            Forms\Components\Toggle::make('autorizacion_firmada')
                ->label('Autorización Firmada'),

            Forms\Components\Textarea::make('observaciones')
                ->maxLength(2000)
                ->rows(3)
                ->columnSpanFull()
                ->label('Observaciones Generales'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('fecha_ingreso')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Ingreso'),
                Tables\Columns\TextColumn::make('fecha_alta')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Alta'),
                Tables\Columns\TextColumn::make('sala')
                    ->label('Sala/Jaula')
                    ->formatStateUsing(fn ($record) => $record->sala . ' - ' . $record->jaula),
                Tables\Columns\TextColumn::make('tipo')
                    ->badge()
                    ->label('Tipo'),
                Tables\Columns\TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'activa' => 'danger',
                        'alta' => 'success',
                        'cancelada' => 'gray',
                        default => 'gray',
                    })
                    ->label('Estado'),
                Tables\Columns\TextColumn::make('costo_estimado')
                    ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                    ->label('Costo Est.'),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }
}
