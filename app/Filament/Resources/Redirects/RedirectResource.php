<?php

namespace App\Filament\Resources\Redirects;

use App\Filament\Resources\Redirects\Pages\ManageRedirects;
use App\Models\PageSeo;
use App\Models\Redirect;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Redirects the client manages (old URLs, campaign short links).
 * Admins only: a wrong redirect can take a page offline.
 */
class RedirectResource extends Resource
{
    protected static ?string $model = Redirect::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedArrowUturnRight;

    protected static string | UnitEnum | null $navigationGroup = 'SEO';

    protected static ?string $navigationLabel = 'Redirects';

    protected static ?string $recordTitleAttribute = 'from_path';

    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('from_path')
                    ->label('From (old path)')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('/old-page')
                    ->helperText('The part of the old URL after the domain.')
                    ->dehydrateStateUsing(fn (?string $state): string => PageSeo::normalizePath($state))
                    ->rule(fn (): \Closure => function (string $attribute, $value, \Closure $fail): void {
                        if (PageSeo::normalizePath($value) === '/') {
                            $fail('The home page cannot be redirected.');
                        }
                    })
                    ->unique(Redirect::class, 'from_path', ignoreRecord: true),
                TextInput::make('to_url')
                    ->label('To')
                    ->required()
                    ->maxLength(2048)
                    ->placeholder('/new-page or https://...')
                    ->helperText('A path on this site or a full URL.')
                    ->regex('#^(/|https?://)#')
                    ->validationMessages(['regex' => 'Start with "/" or "https://".']),
                Select::make('status_code')
                    ->label('Type')
                    ->options(Redirect::STATUS_CODES)
                    ->default(301)
                    ->required()
                    ->helperText('301 for pages that moved for good (keeps their Google ranking). 302 for temporary changes.'),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('from_path')
                    ->label('From')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('to_url')
                    ->label('To')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('status_code')
                    ->label('Type')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('hits')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('last_hit_at')
                    ->label('Last used')
                    ->since()
                    ->placeholder('Never')
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Active'),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Active'),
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

    public static function getPages(): array
    {
        return [
            'index' => ManageRedirects::route('/'),
        ];
    }
}
