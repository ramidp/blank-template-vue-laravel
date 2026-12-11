<?php

namespace App\Filament\Resources\Services\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(120),
                Textarea::make('description')
                    ->required()
                    ->rows(4)
                    ->maxLength(600),
                CuratorPicker::make('image_id')
                    ->label('Image (optional)')
                    ->relationship('image', 'id')
                    ->acceptedFileTypes(['image/*'])
                    ->maxSize(4096),
                Toggle::make('is_active')
                    ->label('Visible on the site')
                    ->default(true),
            ]);
    }
}
