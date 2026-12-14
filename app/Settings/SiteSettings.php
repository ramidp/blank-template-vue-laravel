<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * Values that appear across the whole site, edited in Filament > Settings > Site.
 * Image values are paths relative to public/ (e.g. uploads/brand/logo.png).
 */
class SiteSettings extends Settings
{
    // Brand
    public string $site_name;

    public ?string $tagline;

    public ?string $logo;

    public ?string $favicon;

    public ?string $hero_image;

    public ?string $footer_text;

    // Colors: empty = the grayscale tokens in public/css/style.css
    public ?string $color_bg;

    public ?string $color_surface;

    public ?string $color_text;

    public ?string $color_muted;

    public ?string $color_inverse;

    public ?string $color_on_inverse;

    // Maintenance / coming soon (admins still see the site)
    public bool $maintenance_enabled;

    public ?string $maintenance_message;

    // Business
    public ?string $legal_name;

    public ?string $tax_id;

    public string $business_type;

    public array $opening_hours;

    public ?string $map_embed_url;

    public ?string $latitude;

    public ?string $longitude;

    // SEO
    public ?string $default_meta_description;

    public ?string $default_og_image;

    public string $title_separator;

    public bool $allow_indexing;

    public ?string $robots_extra;

    public ?string $google_site_verification;

    public ?string $bing_site_verification;

    public ?string $facebook_domain_verification;

    // Contact
    public ?string $contact_email;

    public ?string $contact_phone;

    public ?string $address;

    public ?string $whatsapp_number;

    public ?string $whatsapp_message;

    public bool $whatsapp_button;

    // Social
    public ?string $instagram_url;

    public ?string $facebook_url;

    public ?string $linkedin_url;

    public ?string $x_url;

    public ?string $youtube_url;

    public ?string $tiktok_url;

    // Tracking (Google Tag Manager container, e.g. GTM-XXXXXXX)
    public ?string $gtm_id;

    public ?string $head_scripts;

    public ?string $body_scripts;

    // Forms: spam protection (none | turnstile | recaptcha)
    public string $captcha_provider;

    public ?string $captcha_site_key;

    public ?string $captcha_secret_key;

    public float $recaptcha_min_score;

    // Forms: lead delivery
    public array $lead_notification_emails;

    public ?string $leads_webhook_url;

    public bool $autoreply_enabled;

    public ?string $autoreply_subject;

    public ?string $autoreply_body;

    public static function group(): string
    {
        return 'site';
    }

    /**
     * Stored encrypted in the database.
     *
     * @return array<int, string>
     */
    public static function encrypted(): array
    {
        return ['captcha_secret_key'];
    }

    /**
     * Public URL for a stored image path, or null.
     */
    public static function imageUrl(?string $path): ?string
    {
        return filled($path) ? asset($path) : null;
    }

    /**
     * Color overrides as CSS custom properties (only the filled ones).
     *
     * @return array<string, string>
     */
    public function colorTokens(): array
    {
        $tokens = [
            '--color-bg' => $this->color_bg,
            '--color-surface' => $this->color_surface,
            '--color-text' => $this->color_text,
            '--color-muted' => $this->color_muted,
            '--color-inverse' => $this->color_inverse,
            '--color-on-inverse' => $this->color_on_inverse,
        ];

        // Only valid hex colors reach the page
        return array_filter($tokens, fn (?string $value): bool => (bool) preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $value));
    }

    /**
     * wa.me link with the default message, or null.
     */
    public function whatsappUrl(): ?string
    {
        $number = preg_replace('/\D/', '', (string) $this->whatsapp_number);

        if ($number === '') {
            return null;
        }

        $query = filled($this->whatsapp_message) ? '?text='.rawurlencode($this->whatsapp_message) : '';

        return 'https://wa.me/'.$number.$query;
    }
}
