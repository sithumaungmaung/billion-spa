<?php

namespace App\Filament\Resources\Permissions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PermissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //  TextInput::make('name')->required()
                //  ->helperText('Permission name should be in the format of "resource-action" (e.g., "users-create", "users-edit", "users-delete").')
                //  ->label('Permission Name')
                //  ->placeholder('Enter permission name in the format of "resource-action"')
                //  ->unique(ignoreRecord: true)
                //  ->required(),

           TextInput::make('name')
                ->label('Permission Name')
                ->placeholder('rooms-view')
                ->required()
                ->unique(ignoreRecord: true)
                // ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*-(view|create|update|delete|excel-export)$/')
                ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)+$/')
                ->validationMessages([
                    'regex' => 'ပုံစံ: {resource}-{action} (အများအားဖြင့် view, create, update, delete ကိုသုံးပါ · ဥပမာ: rooms-view, rooms-excel-export)။',
                ])
                ->helperText('ပုံစံ: {resource}-{action} · အများအားဖြင့် view, create, update, delete သုံးပါ 
                (လိုအပ်မှ excel-export စသည် ထည့်သင့်ပါသည် · ဥပမာ: rooms-view, create-rooms မရေးရ)'),
            
                TextInput::make('group_name')
                ->label('Group Name')
                ->required()
                // ->unique(ignoreRecord: false)
                 
            ]);
    }
}