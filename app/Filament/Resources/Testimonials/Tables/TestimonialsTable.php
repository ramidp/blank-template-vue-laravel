<?php

namespace App\Filament\Resources\Testimonials\Tables;

use Awcodes\Curator\Components\Tables\CuratorColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TestimonialsTable
{
    /**
     * Drag to reorder (sort_order); the site shows visible rows in this order.
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('avatar'))
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                CuratorColumn::make('avatar')
                    ->label('Photo')
                    ->size(40)
                    ->circular(),
                TextColumn::make('author_name')
                    ->label('Name')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('quote')
                    ->limit(60)
                    ->toggleable(),
                TextColumn::make('rating')
                    ->suffix(' ★')
                    ->placeholder('—'),
                ToggleColumn::make('is_active')
                    ->label('Visible'),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Visible'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
