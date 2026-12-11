<?php

namespace App\Filament\Pages;

use App\Filament\Pages\BasePage;
use BackedEnum;
use Filament\Pages\Page;

class Reports extends BasePage
{

    // Permissions
    protected static function getPermissionName(): string
    {
        return 'reports';
    }

    protected string $view = 'filament.pages.reports';


    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Reports';

    // protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document';
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document-check';
}