<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Filament\Support\LeadSourceColumns;
use App\Models\ContactMessage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('M j, Y H:i')
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('message')
                    ->limit(50)
                    ->toggleable(),
                // Changed right from the list
                SelectColumn::make('status')
                    ->options(ContactMessage::STATUSES)
                    ->selectablePlaceholder(false)
                    ->sortable(),
                ...LeadSourceColumns::columns(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(ContactMessage::STATUSES),
                ...LeadSourceColumns::filters(ContactMessage::class),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
