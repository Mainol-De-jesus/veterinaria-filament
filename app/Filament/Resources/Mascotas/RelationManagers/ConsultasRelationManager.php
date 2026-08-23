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

            Forms\Components\TextInput::make('peso')
                ->numeric()
                ->suffix('kg')
                ->label('Peso de la mascota'),

            Forms\Components\TextInput::make('temperatura')
                ->numeric()
                ->suffix('°C')
                ->label('Temperatura'),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('frecuencia_cardiaca')
                    ->numeric()
                    ->suffix('lpm')
                    ->label('Frecuencia Cardíaca'),

                Forms\Components\TextInput::make('frecuencia_respiratoria')
                    ->numeric()
                    ->suffix('rpm')
                    ->label('Frecuencia Respiratoria'),
            ]),

            Forms\Components\Textarea::make('anamnesis')
                ->rows(3)
                ->columnSpanFull()
                ->label('Anamnesis'),

            Forms\Components\Textarea::make('examen_fisico')
                ->rows(3)
                ->columnSpanFull()
                ->label('Examen Físico'),

            Forms\Components\Textarea::make('diagnostico_presuntivo')
                ->rows(2)
                ->columnSpanFull()
                ->label('Diagnóstico Presuntivo'),

            Forms\Components\Textarea::make('diagnostico_definitivo')
                ->rows(2)
                ->columnSpanFull()
                ->label('Diagnóstico Definitivo'),

            Forms\Components\Textarea::make('tratamiento')
                ->rows(3)
                ->columnSpanFull()
                ->label('Tratamiento / Plan médico'),

            Forms\Components\Select::make('estado')
                ->options([
                    'pendiente' => 'Pendiente',
                    'completada' => 'Completada',
                    'cancelada' => 'Cancelada',
                ])
                ->default('completada')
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
                        'pendiente' => 'warning',
                        'completada' => 'success',
                        'cancelada' => 'danger',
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
                    ->url(fn ($record) => route('consultas.pdf', $record))
                    ->openUrlInNewTab(),
                Actions\DeleteAction::make(),
            ]);
    }
}
