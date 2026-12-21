<?php

namespace App\Filament\Pages;

use App\Filament\Pages\BasePage;
use App\Models\Therapist;
use BackedEnum;
use Filament\Pages\Page;
use Livewire\WithPagination;
use UnitEnum;

class Reports extends BasePage
{

    use WithPagination;
    // Permissions
    protected static function getPermissionName(): string
    {
        return 'report-view';
    }

    // protected string $view = 'filament.pages.reports';

    // protected static ?int $navigationSort = 4;

    // protected static ?string $title = 'Therapists Logs';

    // protected static ?string $navigationLabel = 'Therapist Logs';

    // protected static string | UnitEnum | null  $navigationGroup = 'Reports';

    // // protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document';
    // protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document-check';


    // =x=x====================xxx===============
 




 
}