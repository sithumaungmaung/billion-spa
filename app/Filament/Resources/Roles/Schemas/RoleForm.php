<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabledOn('edit')
                    ->required(),

                Section::make('Permissions')
                    ->schema(
                        Permission::query()
                            ->whereNotNull('group_name')
                            ->get()
                            ->groupBy('group_name')
                            ->map(function ($permissions, $group) {

                                return Section::make(
                                    Str::headline($group)
                                )
                                    ->schema([
                                        CheckboxList::make("permissionGroups.{$group}")
                                            ->label('')
                                            ->options(
                                                $permissions->pluck('name', 'id')
                                            )
                                            ->columns(2)
                                            ->bulkToggleable()
                                            ->afterStateHydrated(
                                                function (
                                                    CheckboxList $component,
                                                    ?Model $record
                                                ) use ($group) {
                                                    $selected = $record
                                                        ? $record->permissions()
                                                            ->where('group_name', $group)
                                                            ->pluck('permissions.id')
                                                            ->map(fn ($id) => (string) $id)
                                                            ->all()
                                                        : [];

                                                    $component->state($selected);
                                                }
                                            ),
                                    ]);
                            })
                            ->values()
                            ->all()
                    )
                    ->columnSpanFull(),
            ]);
    }
}