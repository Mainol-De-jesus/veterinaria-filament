<?php

namespace App\Filament\Resources\Mascotas\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Actions;

class ConsultasRelationManager extends RelationManager
{
    protected static string $relationship = 'consultas';
    protected static ?string $title = 'Historial de Consultas Médicas';
    protected static ?string $modelLabel = 'Consulta';
    protected static ?string $pluralModelLabel = 'Consultas';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('id_empleado')
                ->relationship('veterinario', 'nombre')
                ->required()
                ->label('Veterinario a cargo'),

            \App\Support\FormValidation::peso('peso', 'Peso de la mascota', false, 999.00),

            \App\Support\FormValidation::temperatura('temperatura', 'Temperatura', false),

            Forms\Components\Grid::make(2)->schema([
                \App\Support\FormValidation::frecuencia('frecuencia_cardiaca', 'Frecuencia Cardíaca', 'lpm', false, 999),

                \App\Support\FormValidation::frecuencia('frecuencia_respiratoria', 'Frecuencia Respiratoria', 'rpm', false, 999),
            ]),

            Forms\Components\Textarea::make('anamnesis')
                ->maxLength(2000)
                ->rows(3)
                ->columnSpanFull()
                ->label('Anamnesis'),

            Forms\Components\Textarea::make('examen_fisico')
                ->maxLength(2000)
                ->rows(3)
                ->columnSpanFull()
                ->label('Examen Físico'),

            Forms\Components\Textarea::make('diagnostico_presuntivo')
                ->maxLength(2000)
                ->rows(2)
                ->columnSpanFull()
                ->label('Diagnóstico Presuntivo'),

            Forms\Components\Textarea::make('diagnostico_definitivo')
                ->maxLength(2000)
                ->rows(2)
                ->columnSpanFull()
                ->label('Diagnóstico Definitivo'),

            Forms\Components\Textarea::make('tratamiento')
                ->maxLength(2000)
                ->rows(3)
                ->columnSpanFull()
                ->label('Tratamiento / Plan médico'),

            Forms\Components\Select::make('estado')
                ->options([
                    'abierta' => 'Abierta',
                    'cerrada' => 'Cerrada',
                ])
                ->default('abierta')
                ->required()
                ->label('Estado'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Fecha'),
                Tables\Columns\TextColumn::make('veterinario.nombre')
                    ->sortable()
                    ->label('Veterinario'),
                Tables\Columns\TextColumn::make('peso')
                    ->suffix(' kg')
                    ->label('Peso'),
                Tables\Columns\TextColumn::make('temperatura')
                    ->suffix(' °C')
                    ->label('Temp.'),
                Tables\Columns\TextColumn::make('diagnostico_definitivo')
                    ->limit(40)
                    ->label('Diag. Definitivo'),
                Tables\Columns\TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'abierta' => 'warning',
                        'cerrada' => 'success',
                        default => 'gray',
                    })
                    ->label('Estado'),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Tables\Actions\Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->authorize('ver_consultas')
                    ->visible(fn () => auth()->user()?->can('ver_consultas') ?? false)
                    ->url(fn ($record) => route('consultas.pdf', $record))
                    ->openUrlInNewTab(),
                Actions\DeleteAction::make(),
            ]);
    }
}
