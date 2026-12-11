<?php

namespace App\Filament\Resources\Therapists;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Therapists\Pages\CreateTherapist;
use App\Filament\Resources\Therapists\Pages\EditTherapist;
use App\Filament\Resources\Therapists\Pages\ListTherapists;
use App\Filament\Resources\Therapists\Schemas\TherapistForm;
use App\Filament\Resources\Therapists\Tables\TherapistsTable;
use App\Models\Therapist;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class TherapistResource extends BaseResource
{
    protected static ?string $model = Therapist::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Heart;

    protected static string | UnitEnum | null $navigationGroup = 'Admin, Therapists & Customers ';

    protected static ?string $recordTitleAttribute = 'Therapist';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return TherapistForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TherapistsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('branch_id', session('branch_id'));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTherapists::route('/'),
            'create' => CreateTherapist::route('/create'),
            'edit' => EditTherapist::route('/{record}/edit'),
        ];
    }

    // permission ကို အခြေခံပြီး Admin Resource ကို access လုပ်နိုင်မလားဆိုတာကို စစ်ပါတယ်
    protected static function getPermissionPrefix(): string
    {
        return 'therapists';
    }
}