<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class UserResource extends BaseResource
{

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?string $navigationLabel = "Admin";

    protected static ?string $modelLabel = "Admins";

    protected static string | UnitEnum | null $navigationGroup = 'Admin, Therapists & Customers ';

    protected static ?string $recordTitleAttribute = 'Admin';

    protected static ?int $navigationSort = 1;


    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->role(['admin', 'staff']); // Spatie ရဲ့ role scope ကို သုံးထားတာပါ
    }

    // public static function getEloquentQuery(): Builder
    // {
    //     // Performance ကောင်းအောင် Query ကို Optimize လုပ်ထားပါတယ်
    //     return parent::getEloquentQuery()
    //         ->whereHas('roles', function ($query) {
    //             $query->where('name', 'customer');
    //         });
    // }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email'];
    }


    // permission ကို အခြေခံပြီး Admin Resource ကို access လုပ်နိုင်မလားဆိုတာကို စစ်ပါတယ်

    protected static function getPermissionPrefix(): string
    {
        return 'admin';
    }

}