<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Roles\Support\RolePermissionHelper;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $fieldNames = collect(RolePermissionHelper::getModulesConfig())->pluck('field_name')->toArray();
        foreach ($fieldNames as $field) {
            unset($data[$field]);
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $permissionIds = RolePermissionHelper::extractAllPermissionIdsFromData($this->data);
        if (! empty($permissionIds)) {
            $this->record->syncPermissions($permissionIds);
        }
    }
}
