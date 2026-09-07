<?php

namespace App\Filament\Resources\Roles\Tables;

use App\Filament\Resources\Roles\Support\RolePermissionHelper;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Spatie\Permission\Models\Role;

class RolesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre del Rol')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Administrador'          => 'danger',
                        'Veterinario'            => 'primary',
                        'Recepcionista'          => 'info',
                        'Farmacéutico / Cajero'  => 'warning',
                        default                  => 'gray',
                    }),

                TextColumn::make('users_count')
                    ->label('Usuarios Asignados')
                    ->counts('users')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                TextColumn::make('permissions_count')
                    ->label('Permisos Concedidos')
                    ->counts('permissions')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Fecha de Creación')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('name')
            ->recordActions([
                ViewAction::make()
                    ->modal()
                    ->modalWidth(Width::SevenExtraLarge),

                EditAction::make()
                    ->modal()
                    ->modalWidth(Width::SevenExtraLarge)
                    ->mutateRecordDataUsing(function (Role $record, array $data): array {
                        $modules = RolePermissionHelper::getModulesConfig();
                        foreach ($modules as $moduleKey => $module) {
                            $data[$module['field_name']] = RolePermissionHelper::getAssignedPermissionIdsForModule($record, $moduleKey);
                        }

                        return $data;
                    })
                    ->using(function (Role $record, array $data): Role {
                        $permissionIds = RolePermissionHelper::extractAllPermissionIdsFromData($data);

                        $record->update([
                            'name' => $data['name'],
                        ]);

                        $record->syncPermissions($permissionIds);

                        return $record;
                    }),

                DeleteAction::make()
                    ->hidden(fn (Role $record) => $record->name === 'Administrador'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
