<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Textarea::make('quote')
                    ->required()
                    ->rows(4)
                    ->maxLength(800)
                    ->columnSpanFull(),
                TextInput::make('author_name')
                    ->label('Name')
                    ->required()
                    ->maxLength(120),
                TextInput::make('author_role')
                    ->label('Role or company')
                    ->maxLength(120),
                Select::make('rating')
                    ->options([5 => '5 stars', 4 => '4 stars', 3 => '3 stars', 2 => '2 stars', 1 => '1 star'])
                    ->placeholder('No rating'),
                CuratorPicker::make('avatar_id')
                    ->label('Photo (optional)')
                    ->relationship('avatar', 'id')
                    ->acceptedFileTypes(['image/*'])
                    ->maxSize(4096),
                Toggle::make('is_active')
                    ->label('Visible on the site')
                    ->default(true),
            ]);
    }
}
