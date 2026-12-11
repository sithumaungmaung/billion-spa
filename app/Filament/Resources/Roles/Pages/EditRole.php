<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected array $permissionIds = [];

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->permissionIds = collect($data['permissionGroups'] ?? [])
            ->flatten()
            ->unique()
            ->values()
            ->all();

        unset($data['permissionGroups']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->syncPermissions($this->permissionIds);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}