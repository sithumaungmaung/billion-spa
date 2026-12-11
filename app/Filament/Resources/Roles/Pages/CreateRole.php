<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    // 
    protected array $permissionIds = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->permissionIds = collect($data['permissionGroups'] ?? [])
            ->flatten()
            ->unique()
            ->values()
            ->all();

        unset($data['permissionGroups']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->syncPermissions($this->permissionIds);
    }

}