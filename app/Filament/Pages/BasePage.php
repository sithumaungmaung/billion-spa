<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

abstract class BasePage extends Page
{
    protected static function getPermissionName(): string
    {
        return '';
    }


    protected static function getPermission(string $action): string
    {
        return static::getPermissionName() . '-' . $action;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can(
            static::getPermissionName()
        ) ?? false;
    }

    // public static function canCreate(): bool
    // {
    //     return auth()->user()?->can(
    //         static::getPermission('create')
    //     ) ?? false;
    // }

    // public static function canUpdate(): bool
    // {
    //     return auth()->user()?->can(
    //         static::getPermission('update')
    //     ) ?? false;
    // }

    // public static function canDelete(): bool
    // {
    //     return auth()->user()?->can(
    //         static::getPermission('delete')
    //     ) ?? false;
    // }

}