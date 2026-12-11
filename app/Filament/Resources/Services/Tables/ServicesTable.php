<?php

namespace App\Filament\Resources\Services\Tables;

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

class ServicesTable
{
    /**
     * Drag to reorder (sort_order); the site shows visible rows in this order.
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('image'))
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                CuratorColumn::make('image')
                    ->label('Image')
                    ->size(48),
                TextColumn::make('title')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('description')
                    ->limit(60)
                    ->toggleable(),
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
