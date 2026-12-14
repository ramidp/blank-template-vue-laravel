<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Filament\Support\LeadSourceColumns;
use App\Models\ContactMessage;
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
                Section::make('Follow-up')
                    ->description('Change it with the "Follow-up" button above.')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'new' => 'warning',
                                'contacted' => 'info',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => ContactMessage::STATUSES[$state] ?? $state),
                        TextEntry::make('notes')
                            ->label('Internal notes')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ]),
                LeadSourceColumns::infolistSection(),
            ]);
    }
}
