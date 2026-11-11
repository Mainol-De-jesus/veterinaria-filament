<?php

namespace App\Filament\Resources\Mascotas\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Actions;

class CirugiasRelationManager extends RelationManager
{
    protected static string $relationship = 'cirugias';
    protected static ?string $title = 'Historial de Cirugías';
    protected static ?string $modelLabel = 'Cirugía';
    protected static ?string $pluralModelLabel = 'Cirugías';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('id_empleado')
                ->relationship('empleado', 'nombre')
                ->required()
                ->label('Cirujano principal'),

            Forms\Components\Select::make('id_hospitalizacion')
                ->relationship('hospitalizacion', 'id_hospitalizacion')
                ->placeholder('Seleccionar internamiento (opcional)')
                ->label('Hospitalización asociada'),

            Forms\Components\DateTimePicker::make('fecha_cirugia')
                ->default(now())
                ->required()
                ->seconds(false)
                ->label('Fecha de Cirugía'),

            Forms\Components\TextInput::make('duracion_minutos')
                ->integer()
                ->minValue(1)
                ->maxValue(1440)
                ->suffix('min')
                ->placeholder('60')
                ->label('Duración (minutos)'),

            Forms\Components\TextInput::make('tipo_cirugia')
                ->required()
                ->maxLength(100)
                ->placeholder('Ej: Ovariohisterectomía')
                ->label('Tipo de Cirugía'),

            Forms\Components\Select::make('estado')
                ->options([
                    'programada' => 'Programada',
                    'en_proceso' => 'En proceso',
                    'finalizada' => 'Finalizada',
                    'cancelada' => 'Cancelada',
                ])
                ->default('programada')
                ->required()
                ->label('Estado'),

            Forms\Components\Textarea::make('diagnostico_preoperatorio')
                ->maxLength(2000)
                ->rows(2)
                ->columnSpanFull()
                ->label('Diagnóstico Preoperatorio'),

            Forms\Components\Textarea::make('diagnostico_postoperatorio')
                ->maxLength(2000)
                ->rows(2)
                ->columnSpanFull()
                ->label('Diagnóstico Postoperatorio'),

            Forms\Components\TextInput::make('anestesia_utilizada')
                ->maxLength(100)
                ->placeholder('Ej: Isoflurano')
                ->label('Anestesia Utilizada'),

            \App\Support\FormValidation::moneda('costo', 'Costo', false, 0.00, 999999.99),

            Forms\Components\Toggle::make('consentimiento_firmado')
                ->label('Consentimiento Firmado'),

            Forms\Components\Textarea::make('medicacion_postoperatoria')
                ->maxLength(2000)
                ->rows(2)
                ->columnSpanFull()
                ->label('Medicación Postoperatoria'),

            Forms\Components\Textarea::make('complicaciones')
                ->maxLength(2000)
                ->rows(2)
                ->columnSpanFull()
                ->label('Complicaciones'),

            Forms\Components\Textarea::make('observaciones')
                ->maxLength(2000)
                ->rows(3)
                ->columnSpanFull()
                ->label('Observaciones Adicionales'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('fecha_cirugia')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Fecha'),
                Tables\Columns\TextColumn::make('tipo_cirugia')
                    ->searchable()
                    ->label('Tipo'),
                Tables\Columns\TextColumn::make('empleado.nombre')
                    ->sortable()
                    ->label('Cirujano'),
                Tables\Columns\TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'programada' => 'info',
                        'en_proceso' => 'warning',
                        'finalizada' => 'success',
                        'cancelada' => 'gray',
                        default => 'gray',
                    })
                    ->label('Estado'),
                Tables\Columns\IconColumn::make('consentimiento_firmado')
                    ->boolean()
                    ->label('Consent.'),
                Tables\Columns\TextColumn::make('costo')
                    ->formatStateUsing(fn ($state) => 'RD$ '.number_format((float) $state, 2, '.', ','))
                    ->label('Costo'),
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
