<?php

namespace App\Filament\Support;

use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

/**
 * Shared lead source (UTM) columns, filters and infolist section for every lead table.
 */
class LeadSourceColumns
{
    /**
     * @return array<TextColumn>
     */
    public static function columns(): array
    {
        return [
            TextColumn::make('utm_source')->label('Source')->placeholder('Direct')->searchable()->toggleable(),
            TextColumn::make('utm_medium')->label('Medium')->placeholder('—')->toggleable(),
            TextColumn::make('utm_campaign')->label('Campaign')->placeholder('—')->searchable()->toggleable(),
            TextColumn::make('utm_term')->label('Term')->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('utm_content')->label('Content')->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('gclid')->label('Google click ID')->placeholder('—')->limit(16)->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('fbclid')->label('Meta click ID')->placeholder('—')->limit(16)->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('referrer')->label('Referrer')->placeholder('—')->limit(30)->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('landing_path')->label('Landing page')->placeholder('—')->limit(30)->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Filters by source and by date range.
     *
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $model
     */
    public static function filters(string $model): array
    {
        return [
            SelectFilter::make('utm_source')
                ->label('Source')
                ->options(fn (): array => $model::query()
                    ->whereNotNull('utm_source')
                    ->distinct()
                    ->orderBy('utm_source')
                    ->pluck('utm_source', 'utm_source')
                    ->all()),
            SelectFilter::make('utm_campaign')
                ->label('Campaign')
                ->options(fn (): array => $model::query()
                    ->whereNotNull('utm_campaign')
                    ->distinct()
                    ->orderBy('utm_campaign')
                    ->pluck('utm_campaign', 'utm_campaign')
                    ->all()),
            Filter::make('created_at')
                ->label('Date')
                ->schema([
                    DatePicker::make('from')->label('From'),
                    DatePicker::make('until')->label('Until'),
                ])
                ->query(fn (Builder $query, array $data): Builder => $query
                    ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '>=', $date))
                    ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '<=', $date))),
        ];
    }

    /**
     * Read-only section for the View page.
     */
    public static function infolistSection(): Section
    {
        return Section::make('Lead source')
            ->description('The campaign that brought this visitor (first visit).')
            ->columns(2)
            ->schema([
                TextEntry::make('utm_source')->label('Source')->placeholder('Direct'),
                TextEntry::make('utm_medium')->label('Medium')->placeholder('—'),
                TextEntry::make('utm_campaign')->label('Campaign')->placeholder('—'),
                TextEntry::make('utm_term')->label('Term')->placeholder('—'),
                TextEntry::make('utm_content')->label('Content')->placeholder('—'),
                TextEntry::make('gclid')->label('Google click ID')->placeholder('—'),
                TextEntry::make('fbclid')->label('Meta click ID')->placeholder('—'),
                TextEntry::make('referrer')->label('Referrer')->placeholder('—'),
                TextEntry::make('landing_path')->label('Landing page')->placeholder('—'),
            ]);
    }
}
