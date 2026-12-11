<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(120),
                TextInput::make('role')
                    ->required()
                    ->maxLength(120),
                Textarea::make('bio')
                    ->rows(3)
                    ->maxLength(400)
                    ->columnSpanFull(),
                CuratorPicker::make('photo_id')
                    ->label('Photo')
                    ->relationship('photo', 'id')
                    ->acceptedFileTypes(['image/*'])
                    ->maxSize(4096),
                TextInput::make('linkedin_url')
                    ->label('LinkedIn URL')
                    ->url()
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->label('Visible on the site')
                    ->default(true),
            ]);
    }
}
