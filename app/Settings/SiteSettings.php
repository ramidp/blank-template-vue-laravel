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

    // SEO
    public ?string $default_meta_description;

    public ?string $default_og_image;

    // Contact
    public ?string $contact_email;

    public ?string $contact_phone;

    public ?string $address;

    // Social
    public ?string $instagram_url;

    public ?string $facebook_url;

    public ?string $linkedin_url;

    public ?string $x_url;

    public ?string $youtube_url;

    // Tracking (Google Tag Manager container, e.g. GTM-XXXXXXX)
    public ?string $gtm_id;

    public static function group(): string
    {
        return 'site';
    }

    /**
     * Public URL for a stored image path, or null.
     */
    public static function imageUrl(?string $path): ?string
    {
        return filled($path) ? asset($path) : null;
    }
}
