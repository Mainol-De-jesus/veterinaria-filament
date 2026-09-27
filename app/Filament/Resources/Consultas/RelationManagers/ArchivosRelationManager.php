<?php

namespace App\Filament\Resources\Consultas\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Actions;

class ArchivosRelationManager extends RelationManager
{
    protected static string $relationship = 'archivos';
    protected static ?string $title = 'Estudios y archivos';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('tipo')
                ->options([
                    'laboratorio' => 'Laboratorio',
                    'rayos_x'     => 'Rayos X',
                    'ecografia'   => 'Ecografía',
                    'fotos'       => 'Fotos',
                    'pdf'         => 'PDF',
                    'resultados'  => 'Resultados',
                ])
                ->required(),

            Forms\Components\FileUpload::make('archivo')
                ->directory('consultas')
                ->storeFileNamesIn('nombre_original')
                ->downloadable()
                ->openable()
                ->required(),

            Forms\Components\TextInput::make('nombre_original')
                ->label('Nombre del archivo')
                ->maxLength(255)
                ->placeholder('Auto-detectado del archivo subido')
                ->dehydrated(fn ($state) => filled($state)),

            Forms\Components\Textarea::make('descripcion')
                ->label('Descripción / Comentarios')
                ->maxLength(500)
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\DatePicker::make('fecha_estudio')
                ->label('Fecha del Estudio')
                ->default(now()),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tipo')->badge(),
                Tables\Columns\TextColumn::make('nombre_original')->label('Archivo')->searchable(),
                Tables\Columns\TextColumn::make('fecha_estudio')->date(),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d/m/Y H:i'),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }
}

