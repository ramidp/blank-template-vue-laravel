<?php

namespace App\Filament\Pages;

use App\Filament\SiteImage;
use App\Settings\SiteSettings;
use App\Support\Captcha;
use App\Support\ImageVariants;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Throwable;
use UnitEnum;

/**
 * Site settings: values that appear across the whole site.
 * Only panel admins (role "admin") see this page; editors manage content only.
 */
class ManageSite extends SettingsPage
{
    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string | UnitEnum | null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Site';

    protected static ?string $title = 'Site settings';

    protected static ?int $navigationSort = 1;

    protected static string $settings = SiteSettings::class;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Tabs::make('Settings')
                    ->persistTabInQueryString()
                    ->tabs([
                        $this->brandTab(),
                        $this->businessTab(),
                        $this->seoTab(),
                        $this->trackingTab(),
                        $this->formsTab(),
                    ]),
            ]);
    }

    private function brandTab(): Tab
    {
        return Tab::make('Brand')
            ->icon(Heroicon::OutlinedSwatch)
            ->schema([
                Section::make('Identity')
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
                        Textarea::make('footer_text')
                            ->label('Footer text')
                            ->rows(2)
                            ->maxLength(300)
                            ->helperText('Short line under the logo in the footer. Empty = the tagline.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Colors')
                    ->description('Empty = the grayscale theme. Check that text keeps enough contrast (4.5:1) on its background.')
                    ->columns(3)
                    ->collapsible()
                    ->schema([
                        ColorPicker::make('color_bg')->label('Background'),
                        ColorPicker::make('color_surface')->label('Alternate background'),
                        ColorPicker::make('color_text')->label('Text'),
                        ColorPicker::make('color_muted')->label('Secondary text'),
                        ColorPicker::make('color_inverse')->label('Dark band and primary buttons'),
                        ColorPicker::make('color_on_inverse')->label('Text on dark band'),
                    ]),

                Section::make('Coming soon')
                    ->description('Visitors see a "coming soon" page; logged-in panel users still see the whole site.')
                    ->collapsible()
                    ->schema([
                        Toggle::make('maintenance_enabled')
                            ->label('Show the "coming soon" page')
                            ->live(),
                        Textarea::make('maintenance_message')
                            ->label('Message')
                            ->rows(2)
                            ->maxLength(300)
                            ->visible(fn (Get $get): bool => (bool) $get('maintenance_enabled')),
                    ]),
            ]);
    }

    private function businessTab(): Tab
    {
        return Tab::make('Business')
            ->icon(Heroicon::OutlinedBuildingStorefront)
            ->schema([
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

                Section::make('WhatsApp')
                    ->columns(2)
                    ->schema([
                        TextInput::make('whatsapp_number')
                            ->label('WhatsApp number')
                            ->tel()
                            ->placeholder('+54 9 11 1234 5678')
                            ->helperText('With country and area code.')
                            ->maxLength(30),
                        TextInput::make('whatsapp_message')
                            ->label('Default message')
                            ->maxLength(200),
                        Toggle::make('whatsapp_button')
                            ->label('Show the floating WhatsApp button')
                            ->columnSpanFull(),
                    ]),

                Section::make('Company')
                    ->columns(2)
                    ->schema([
                        TextInput::make('legal_name')
                            ->label('Legal name')
                            ->maxLength(200),
                        TextInput::make('tax_id')
                            ->label('Tax ID (CUIT, EIN, VAT...)')
                            ->maxLength(50),
                        Select::make('business_type')
                            ->label('Business type (for Google)')
                            ->options([
                                'Organization' => 'Company or brand (no shop open to the public)',
                                'LocalBusiness' => 'Local business (place customers visit)',
                                'ProfessionalService' => 'Professional service (lawyers, consultants...)',
                                'Store' => 'Store',
                                'Restaurant' => 'Restaurant',
                            ])
                            ->required()
                            ->default('Organization'),
                    ]),

                Section::make('Opening hours')
                    ->collapsible()
                    ->schema([
                        Repeater::make('opening_hours')
                            ->hiddenLabel()
                            ->columns(2)
                            ->defaultItems(0)
                            ->addActionLabel('Add hours')
                            ->reorderable()
                            ->schema([
                                TextInput::make('days')
                                    ->label('Days')
                                    ->placeholder('Monday to Friday')
                                    ->required()
                                    ->maxLength(60),
                                TextInput::make('hours')
                                    ->label('Hours')
                                    ->placeholder('9:00 - 18:00')
                                    ->required()
                                    ->maxLength(60),
                            ]),
                    ]),

                Section::make('Map')
                    ->columns(2)
                    ->collapsible()
                    ->schema([
                        TextInput::make('map_embed_url')
                            ->label('Google Maps embed URL')
                            ->url()
                            ->maxLength(2048)
                            ->helperText('Google Maps > Share > Embed a map > copy only the src="..." URL.')
                            ->columnSpanFull(),
                        TextInput::make('latitude')
                            ->numeric()
                            ->minValue(-90)
                            ->maxValue(90),
                        TextInput::make('longitude')
                            ->numeric()
                            ->minValue(-180)
                            ->maxValue(180),
                    ]),

                Section::make('Social')
                    ->columns(2)
                    ->collapsible()
                    ->schema([
                        TextInput::make('instagram_url')->label('Instagram')->url()->maxLength(255),
                        TextInput::make('facebook_url')->label('Facebook')->url()->maxLength(255),
                        TextInput::make('linkedin_url')->label('LinkedIn')->url()->maxLength(255),
                        TextInput::make('x_url')->label('X')->url()->maxLength(255),
                        TextInput::make('youtube_url')->label('YouTube')->url()->maxLength(255),
                        TextInput::make('tiktok_url')->label('TikTok')->url()->maxLength(255),
                    ]),
            ]);
    }

    private function seoTab(): Tab
    {
        return Tab::make('SEO')
            ->icon(Heroicon::OutlinedMagnifyingGlass)
            ->schema([
                Section::make('Defaults')
                    ->description('Used when a page has no values of its own (per-page values: SEO > Pages).')
                    ->columns(2)
                    ->schema([
                        Textarea::make('default_meta_description')
                            ->label('Default meta description')
                            ->rows(3)
                            ->maxLength(320)
                            ->helperText('Shown in search results. About 150-160 characters.')
                            ->columnSpanFull(),
                        Select::make('title_separator')
                            ->label('Title separator')
                            ->options(['|' => 'Page | Site', '-' => 'Page - Site', '·' => 'Page · Site', '—' => 'Page — Site'])
                            ->required()
                            ->default('|'),
                        SiteImage::upload('default_og_image', 'brand')
                            ->label('Default share image')
                            ->helperText('Shown when a page is shared on social media. Cropped to 1200 × 630 px on save.')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
                    ]),

                Section::make('Search engines')
                    ->schema([
                        Toggle::make('allow_indexing')
                            ->label('Allow search engines to index the site')
                            ->helperText('Off: robots.txt blocks every crawler. Sites outside production are always blocked.'),
                        Textarea::make('robots_extra')
                            ->label('Extra robots.txt lines')
                            ->rows(3)
                            ->placeholder("Disallow: /private\nUser-agent: GPTBot\nDisallow: /")
                            ->helperText('Added before the Sitemap line.'),
                    ]),

                Section::make('Ownership verification')
                    ->description('Paste only the code (content="...") each tool gives you.')
                    ->columns(3)
                    ->collapsible()
                    ->schema([
                        TextInput::make('google_site_verification')->label('Google Search Console')->maxLength(100),
                        TextInput::make('bing_site_verification')->label('Bing Webmaster Tools')->maxLength(100),
                        TextInput::make('facebook_domain_verification')->label('Meta domain verification')->maxLength(100),
                    ]),
            ]);
    }

    private function trackingTab(): Tab
    {
        return Tab::make('Tracking')
            ->icon(Heroicon::OutlinedChartBar)
            ->schema([
                Section::make('Google Tag Manager')
                    ->description('All tags (GA4, Meta Pixel, Google Ads, TikTok...) are configured inside Google Tag Manager, so they respect the cookie banner.')
                    ->schema([
                        TextInput::make('gtm_id')
                            ->label('Google Tag Manager container ID')
                            ->placeholder('GTM-XXXXXXX')
                            ->regex('/^GTM-[A-Z0-9]+$/')
                            ->validationMessages([
                                'regex' => 'Use the format GTM-XXXXXXX.',
                            ]),
                    ]),

                Section::make('Custom scripts')
                    ->description('Only for code that cannot go through Google Tag Manager (chat widgets, verification snippets). These scripts load for every visitor without waiting for cookie consent.')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Textarea::make('head_scripts')
                            ->label('Before </head>')
                            ->rows(5)
                            ->extraInputAttributes(['style' => 'font-family: monospace;']),
                        Textarea::make('body_scripts')
                            ->label('Before </body>')
                            ->rows(5)
                            ->extraInputAttributes(['style' => 'font-family: monospace;']),
                    ]),
            ]);
    }

    private function formsTab(): Tab
    {
        return Tab::make('Forms')
            ->icon(Heroicon::OutlinedEnvelope)
            ->schema([
                Section::make('Spam protection')
                    ->description('A hidden honeypot and a time trap always protect every form. A captcha adds a second layer.')
                    ->columns(2)
                    ->schema([
                        Select::make('captcha_provider')
                            ->label('Captcha')
                            ->options(Captcha::PROVIDERS)
                            ->required()
                            ->default('none')
                            ->live()
                            ->columnSpanFull(),
                        TextInput::make('captcha_site_key')
                            ->label('Site key')
                            ->maxLength(255)
                            ->required(fn (Get $get): bool => $get('captcha_provider') !== 'none')
                            ->visible(fn (Get $get): bool => $get('captcha_provider') !== 'none'),
                        TextInput::make('captcha_secret_key')
                            ->label('Secret key')
                            ->password()
                            ->revealable()
                            ->maxLength(255)
                            ->helperText('Stored encrypted.')
                            ->required(fn (Get $get): bool => $get('captcha_provider') !== 'none')
                            ->visible(fn (Get $get): bool => $get('captcha_provider') !== 'none'),
                        TextInput::make('recaptcha_min_score')
                            ->label('Minimum score')
                            ->numeric()
                            ->minValue(0.1)
                            ->maxValue(0.9)
                            ->step(0.1)
                            ->default(0.5)
                            ->helperText('0.1 lets almost everyone through, 0.9 is very strict. 0.5 is a good start.')
                            ->visible(fn (Get $get): bool => $get('captcha_provider') === 'recaptcha'),
                    ]),

                Section::make('New leads')
                    ->description('Every contact message and subscriber is saved in Leads; these send a copy elsewhere.')
                    ->schema([
                        TagsInput::make('lead_notification_emails')
                            ->label('Notify these emails')
                            ->placeholder('Type an email and press Enter')
                            ->nestedRecursiveRules(['email']),
                        TextInput::make('leads_webhook_url')
                            ->label('Webhook URL (Zapier, Make, CRM)')
                            ->url()
                            ->maxLength(2048)
                            ->helperText('Receives a JSON POST with every new lead.'),
                    ]),

                Section::make('Auto-reply')
                    ->description('Email sent to the visitor after the contact form.')
                    ->collapsible()
                    ->schema([
                        Toggle::make('autoreply_enabled')
                            ->label('Send an auto-reply')
                            ->live(),
                        TextInput::make('autoreply_subject')
                            ->label('Subject')
                            ->maxLength(150)
                            ->visible(fn (Get $get): bool => (bool) $get('autoreply_enabled')),
                        Textarea::make('autoreply_body')
                            ->label('Message')
                            ->rows(5)
                            ->maxLength(3000)
                            ->visible(fn (Get $get): bool => (bool) $get('autoreply_enabled')),
                    ]),
            ]);
    }

    /**
     * Tools for the admin: test the mail setup and clear the cache.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('sendTestEmail')
                ->label('Send test email')
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->color('gray')
                ->requiresConfirmation()
                ->modalDescription(fn (): string => 'A test email will be sent to '.auth()->user()->email.'.')
                ->action(function (): void {
                    try {
                        Mail::raw('Mail is configured correctly for '.app(SiteSettings::class)->site_name.'.', function ($message): void {
                            $message->to(auth()->user()->email)->subject('Test email');
                        });

                        Notification::make()
                            ->title('Test email sent')
                            ->body(config('mail.default') === 'log' ? 'MAIL_MAILER is "log": the email is in storage/logs/laravel.log.' : null)
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('The email could not be sent')
                            ->body($e->getMessage())
                            ->danger()
                            ->persistent()
                            ->send();
                    }
                }),
            Action::make('clearCache')
                ->label('Clear cache')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->requiresConfirmation()
                ->modalDescription('Use it when a change does not show on the site.')
                ->action(function (): void {
                    Artisan::call('cache:clear');
                    Artisan::call('view:clear');

                    Notification::make()->title('Cache cleared')->success()->send();
                }),
        ];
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
