<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Filament\Resources\Roles\Support\RolePermissionHelper;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        $modules = RolePermissionHelper::getModulesConfig();

        $tabs = [];
        foreach ($modules as $moduleKey => $module) {
            $tabs[] = Tab::make($module['label'])
                ->icon($module['tab_icon'])
                ->schema([
                    CheckboxList::make($module['field_name'])
                        ->hiddenLabel()
                        ->options(RolePermissionHelper::getOptionsForModule($moduleKey))
                        ->descriptions(RolePermissionHelper::getDescriptionsForModule($moduleKey))
                        ->columns(2)
                        ->bulkToggleable()
                        ->searchable()
                        ->helperText($module['description']),
                ]);
        }

        return $schema->components([
            Section::make('Detalles del Rol')
                ->description('Define el nombre identificador para este perfil de usuario en el sistema.')
                ->icon('heroicon-o-shield-check')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('Nombre del Rol')
                            ->placeholder('Ej: Médico Veterinario, Recepcionista, Asistente...')
                            ->required()
                            ->unique('roles', 'name', ignoreRecord: true)
                            ->maxLength(100)
                            ->prefixIcon('heroicon-o-identification'),

                        TextInput::make('guard_name')
                            ->label('Guard de Seguridad')
                            ->default('web')
                            ->disabled()
                            ->dehydrated()
                            ->prefixIcon('heroicon-o-lock-closed')
                            ->helperText('Ámbito de autenticación del sistema (web).'),
                    ]),
                ]),

            Section::make('Matriz de Permisos por Módulo')
                ->description('Navega por las pestañas para configurar los accesos de cada área. Puedes marcar o desmarcar todos los permisos de un módulo con un solo clic.')
                ->icon('heroicon-o-key')
                ->schema([
                    Tabs::make('PermisosPorModulo')
                        ->tabs($tabs),
                ]),
        ]);
    }
}
