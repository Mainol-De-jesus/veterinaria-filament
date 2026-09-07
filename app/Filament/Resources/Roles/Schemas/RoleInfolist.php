<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Filament\Resources\Roles\Support\RolePermissionHelper;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class RoleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $modules = RolePermissionHelper::getModulesConfig();

        $tabs = [];
        foreach ($modules as $moduleKey => $module) {
            $tabs[] = Tab::make($module['label'])
                ->icon($module['tab_icon'])
                ->badge(function ($record) use ($moduleKey) {
                    $ids = RolePermissionHelper::getAssignedPermissionIdsForModule($record, $moduleKey);
                    $count = count($ids);

                    return $count > 0 ? (string) $count : null;
                })
                ->badgeColor('success')
                ->schema([
                    TextEntry::make('modulo_' . $moduleKey . '_permissions')
                        ->hiddenLabel()
                        ->state(function ($record) use ($moduleKey, $module) {
                            $assignedIds = RolePermissionHelper::getAssignedPermissionIdsForModule($record, $moduleKey);
                            if (empty($assignedIds)) {
                                return null;
                            }

                            $options = RolePermissionHelper::getOptionsForModule($moduleKey);
                            $labels = [];
                            foreach ($assignedIds as $id) {
                                if (isset($options[$id])) {
                                    $labels[] = $options[$id];
                                }
                            }

                            return $labels;
                        })
                        ->badge()
                        ->color('success')
                        ->placeholder('No tiene permisos asignados en este módulo.'),
                ]);
        }

        return $schema->components([
            Section::make('Información del Rol')
                ->icon('heroicon-o-shield-check')
                ->schema([
                    Grid::make(4)->schema([
                        TextEntry::make('name')
                            ->label('Nombre del Rol')
                            ->badge()
                            ->color('primary')
                            ->weight('bold'),

                        TextEntry::make('guard_name')
                            ->label('Guard')
                            ->badge()
                            ->color('gray'),

                        TextEntry::make('users_count')
                            ->label('Usuarios Asignados')
                            ->state(fn ($record) => $record->users()->count() . ' usuario(s)')
                            ->badge()
                            ->color('info'),

                        TextEntry::make('created_at')
                            ->label('Fecha de Registro')
                            ->dateTime('d/m/Y H:i'),
                    ]),
                ]),

            Section::make('Permisos Concedidos por Módulo')
                ->description('Detalle de privilegios activos clasificados por cada área de la veterinaria.')
                ->icon('heroicon-o-key')
                ->schema([
                    Tabs::make('InfolistPermisos')
                        ->tabs($tabs),
                ]),
        ]);
    }
}
