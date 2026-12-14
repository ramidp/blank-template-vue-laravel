<?php

namespace App\Filament\Resources\PageSeos;

use App\Filament\Resources\PageSeos\Pages\ManagePageSeos;
use App\Filament\SiteImage;
use App\Models\PageSeo;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * SEO per page: title, description, share image, canonical and noindex for any URL path.
 * These values win over the ones set in code; empty fields keep the page's own value.
 */
class PageSeoResource extends Resource
{
    protected static ?string $model = PageSeo::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedDocumentMagnifyingGlass;

    protected static string | UnitEnum | null $navigationGroup = 'SEO';

    protected static ?string $navigationLabel = 'Pages';

    protected static ?string $modelLabel = 'page SEO';

    protected static ?string $pluralModelLabel = 'page SEO';

    protected static ?string $recordTitleAttribute = 'path';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('path')
                    ->label('Page path')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('/')
                    ->helperText('The part of the URL after the domain: "/" for the home page, "/privacy", "/blog/my-post".')
                    ->dehydrateStateUsing(fn (?string $state): string => PageSeo::normalizePath($state))
                    ->unique(PageSeo::class, 'path', ignoreRecord: true),
                TextInput::make('title')
                    ->label('Meta title')
                    ->maxLength(70)
                    ->helperText('The site name is added after it. About 50-60 characters.'),
                Textarea::make('description')
                    ->label('Meta description')
                    ->rows(3)
                    ->maxLength(320)
                    ->helperText('About 150-160 characters.'),
                SiteImage::upload('og_image', 'seo')
                    ->label('Share image')
                    ->helperText('1200 × 630 px. Empty = the page image or the default share image.')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
                TextInput::make('canonical_url')
                    ->label('Canonical URL')
                    ->url()
                    ->maxLength(2048)
                    ->helperText('Only when this content lives at another URL. Empty = this page.'),
                Toggle::make('noindex')
                    ->label('Hide from search engines (noindex)')
                    ->helperText('Also removes the page from the sitemap.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('path')
            ->columns([
                TextColumn::make('path')
                    ->label('Page')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('title')
                    ->placeholder('—')
                    ->limit(40),
                TextColumn::make('description')
                    ->placeholder('—')
                    ->limit(50)
                    ->toggleable(),
                IconColumn::make('noindex')
                    ->label('Noindex')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->since()
                    ->sortable(),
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
            'index' => ManagePageSeos::route('/'),
        ];
    }
}
