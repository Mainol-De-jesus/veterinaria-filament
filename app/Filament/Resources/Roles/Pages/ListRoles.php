<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Roles\Support\RolePermissionHelper;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;
use Spatie\Permission\Models\Role;

class ListRoles extends ListRecords
{
    protected static string $resource = RoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modal()
                ->modalWidth(Width::SevenExtraLarge)
                ->using(function (array $data): Role {
                    $permissionIds = RolePermissionHelper::extractAllPermissionIdsFromData($data);

                    $role = Role::create([
                        'name'       => $data['name'],
                        'guard_name' => $data['guard_name'] ?? 'web',
                    ]);

                    if (! empty($permissionIds)) {
                        $role->syncPermissions($permissionIds);
                    }

                    return $role;
                }),
        ];
    }
}
