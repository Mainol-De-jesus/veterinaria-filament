<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Usuario')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nombre Completo')
                                ->placeholder('Ej: Dr. Alejandro Morales')
                                ->required(),

                            TextInput::make('email')
                                ->label('Correo Electrónico')
                                ->email()
                                ->required()
                                ->unique('users', 'email', ignoreRecord: true),
                        ]),

                        Grid::make(2)->schema([
                            TextInput::make('password')
                                ->label('Contraseña')
                                ->password()
                                ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                                ->dehydrated(fn ($state) => filled($state))
                                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                                ->helperText('Dejar en blanco si no deseas cambiar la contraseña.'),

                            DateTimePicker::make('email_verified_at')
                                ->label('Fecha de Verificación de Email'),
                        ]),
                    ]),

                Section::make('Control de Acceso & Roles')
                    ->description('Asigna uno o más roles de seguridad a este usuario.')
                    ->schema([
                        Select::make('roles')
                            ->label('Roles Asignados')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->required()
                            ->helperText('Define las vistas y permisos a los que el usuario tendrá acceso.'),
                    ]),
            ]);
    }
}
