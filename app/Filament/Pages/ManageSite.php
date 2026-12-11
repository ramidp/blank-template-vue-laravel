<?php

namespace App\Filament\Pages;

use App\Filament\SiteImage;
use App\Settings\SiteSettings;
use App\Support\ImageVariants;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Site settings: values that appear across the whole site.
 */
class ManageSite extends SettingsPage
{
    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string | UnitEnum | null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Site';

    protected static ?string $title = 'Site settings';

    protected static ?int $navigationSort = 1;

    protected static string $settings = SiteSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Brand')
                    ->description('Name, logo and the main images of the site.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Site name')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('tagline')
                            ->label('Tagline')
                            ->maxLength(160),
                        SiteImage::upload('logo', 'brand')
                            ->label('Logo')
                            ->helperText('SVG or PNG with transparent background.')
                            ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/webp', 'image/jpeg']),
                        SiteImage::upload('favicon', 'brand')
                            ->label('Favicon')
                            ->helperText('Square PNG or ICO, 512 × 512 px recommended.')
                            ->acceptedFileTypes(['image/png', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/svg+xml']),
                        SiteImage::upload('hero_image', 'brand')
                            ->label('Hero image')
                            ->helperText('Main image at the top of the home page (the page\'s LCP). JPG or WebP, at least 1440 px wide. Optimized WebP versions are generated on save.')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->columnSpanFull(),
                    ]),

                Section::make('SEO')
                    ->description('Defaults used when a page has no values of its own.')
                    ->schema([
                        Textarea::make('default_meta_description')
                            ->label('Default meta description')
                            ->rows(3)
                            ->maxLength(320)
                            ->helperText('Shown in search results. About 150-160 characters.'),
                        SiteImage::upload('default_og_image', 'brand')
                            ->label('Default share image')
                            ->helperText('Shown when a page is shared on social media. Cropped to 1200 × 630 px on save.')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
                    ]),

                Section::make('Contact')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact_email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('contact_phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(50),
                        TextInput::make('address')
                            ->label('Address')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),

                Section::make('Social')
                    ->columns(2)
                    ->schema([
                        TextInput::make('instagram_url')->label('Instagram')->url()->maxLength(255),
                        TextInput::make('facebook_url')->label('Facebook')->url()->maxLength(255),
                        TextInput::make('linkedin_url')->label('LinkedIn')->url()->maxLength(255),
                        TextInput::make('x_url')->label('X')->url()->maxLength(255),
                        TextInput::make('youtube_url')->label('YouTube')->url()->maxLength(255),
                    ]),

                Section::make('Tracking')
                    ->description('All tags (GA4, Meta Pixel, Google Ads...) are configured inside Google Tag Manager.')
                    ->schema([
                        TextInput::make('gtm_id')
                            ->label('Google Tag Manager container ID')
                            ->placeholder('GTM-XXXXXXX')
                            ->regex('/^GTM-[A-Z0-9]+$/')
                            ->validationMessages([
                                'regex' => 'Use the format GTM-XXXXXXX.',
                            ]),
                    ]),
            ]);
    }

    /**
     * Generate the WebP and share-image variants of the brand images after saving.
     */
    protected function afterSave(): void
    {
        $settings = app(SiteSettings::class);

        if (! ImageVariants::canConvert()) {
            Notification::make()
                ->title('Images were saved without optimization')
                ->body('Enable the gd PHP extension so WebP versions are generated.')
                ->warning()
                ->send();

            return;
        }

        foreach ([$settings->hero_image, $settings->default_og_image] as $path) {
            ImageVariants::generate($path);
        }
    }
}
