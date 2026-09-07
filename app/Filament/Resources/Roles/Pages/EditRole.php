<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Roles\Support\RolePermissionHelper;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $modules = RolePermissionHelper::getModulesConfig();
        foreach ($modules as $moduleKey => $module) {
            $data[$module['field_name']] = RolePermissionHelper::getAssignedPermissionIdsForModule($this->record, $moduleKey);
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $fieldNames = collect(RolePermissionHelper::getModulesConfig())->pluck('field_name')->toArray();
        foreach ($fieldNames as $field) {
            unset($data[$field]);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $permissionIds = RolePermissionHelper::extractAllPermissionIdsFromData($this->data);
        $this->record->syncPermissions($permissionIds);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn () => $this->record->name === 'Administrador'),
        ];
    }
}
