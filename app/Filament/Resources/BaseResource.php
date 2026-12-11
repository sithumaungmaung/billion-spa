<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;

abstract class BaseResource extends Resource
{
    protected static function getPermissionPrefix(): string
    {
        return '';
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can(
            static::getPermissionPrefix() . '-view'
        ) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can(
            static::getPermissionPrefix() . '-create'
        ) ?? false;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can(
            static::getPermissionPrefix() . '-update'
        ) ?? false;
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can(
            static::getPermissionPrefix() . '-delete'
        ) ?? false;
    }
}