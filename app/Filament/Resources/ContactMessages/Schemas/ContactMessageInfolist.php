<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Filament\Support\LeadSourceColumns;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Message')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email')
                            ->copyable(),
                        TextEntry::make('phone')
                            ->placeholder('—')
                            ->copyable(),
                        TextEntry::make('created_at')
                            ->label('Received')
                            ->dateTime('M j, Y H:i'),
                        TextEntry::make('message')
                            ->columnSpanFull()
                            ->prose(),
                    ]),
                LeadSourceColumns::infolistSection(),
            ]);
    }
}
