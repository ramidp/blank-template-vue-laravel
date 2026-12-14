<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                IconColumn::make('is_admin')
                    ->label('Panel')
                    ->boolean(),
                TextColumn::make('role')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->state(fn (User $record): ?string => $record->is_admin ? $record->role : null)
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->label('Joined')
                    ->date('M j, Y')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_admin')
                    ->label('Panel access'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    // Nobody can delete their own account from here
                    ->hidden(fn (User $record): bool => $record->is(auth()->user())),
            ]);
    }
}
