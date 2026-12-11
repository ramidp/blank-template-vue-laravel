<?php

namespace App\Filament\Resources\Subscribers\Tables;

use App\Filament\Support\LeadSourceColumns;
use App\Models\Subscriber;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubscribersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('email')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),
                TextColumn::make('created_at')
                    ->label('Subscribed')
                    ->dateTime('M j, Y H:i')
                    ->sortable(),
                ...LeadSourceColumns::columns(),
            ])
            ->filters(LeadSourceColumns::filters(Subscriber::class))
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
