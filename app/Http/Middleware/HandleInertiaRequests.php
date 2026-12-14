<?php

namespace App\Http\Middleware;

use App\Models\PageSeo;
use App\Settings\SiteSettings;
use App\Support\Captcha;
use App\Support\ImageVariants;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),

            // Logged-in visitor (only the fields the front needs)
            'auth' => [
                'user' => fn () => $request->user()
                    ? $request->user()->only(['id', 'name', 'email'])
                    : null,
            ],

            // One-time messages set with ->with('<key>', '...')
            // (no session on error pages rendered outside the web middleware, e.g. a 404)
            'flash' => [
                'contact_success' => fn () => $request->hasSession() ? $request->session()->get('contact_success') : null,
                'newsletter_success' => fn () => $request->hasSession() ? $request->session()->get('newsletter_success') : null,
                'status' => fn () => $request->hasSession() ? $request->session()->get('status') : null,
            ],

            // Site settings from the admin (brand, SEO defaults, contact, social)
            'site' => fn () => $this->siteProps(),

            // Canonical URL (no query string, except ?page=N on paginated lists)
            'url' => fn () => $this->canonicalUrl($request),

            // SEO overrides for this path from Filament > SEO > Pages (win over the page's own values)
            'page_seo' => fn () => $this->pageSeoProps($request),

            // Captcha widget for public forms (provider + site key, never the secret)
            'captcha' => fn () => Captcha::frontConfig(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function siteProps(): array
    {
        $settings = rescue(fn () => app(SiteSettings::class), null, false);

        if (! $settings) {
            return [
                'name' => config('app.name'),
                'tagline' => null,
                'logo' => null,
                'favicon' => asset('favicon.ico'),
                'hero_image' => null,
                'description' => null,
                'og_image' => null,
                'og_image_width' => null,
                'og_image_height' => null,
                'contact' => ['email' => null, 'phone' => null, 'address' => null, 'whatsapp' => null],
                'social' => [],
                'footer_text' => null,
                'title_separator' => '|',
                'whatsapp_button' => false,
                'maintenance_message' => null,
                'business' => [
                    'type' => 'Organization',
                    'legal_name' => null,
                    'tax_id' => null,
                    'opening_hours' => [],
                    'map_embed_url' => null,
                    'latitude' => null,
                    'longitude' => null,
                ],
            ];
        }

        return [
            'name' => $settings->site_name,
            'tagline' => $settings->tagline,
            'logo' => SiteSettings::imageUrl($settings->logo),
            'favicon' => SiteSettings::imageUrl($settings->favicon) ?? asset('favicon.ico'),
            // { src, srcset, width, height, alt, og }: responsive WebP versions for the LCP image
            'hero_image' => ImageVariants::payload($settings->hero_image),
            'description' => $settings->default_meta_description,
            ...$this->ogImageProps($settings),
            'contact' => [
                'email' => $settings->contact_email,
                'phone' => $settings->contact_phone,
                'address' => $settings->address,
                'whatsapp' => $settings->whatsappUrl(),
            ],
            'social' => array_filter([
                'instagram' => $settings->instagram_url,
                'facebook' => $settings->facebook_url,
                'linkedin' => $settings->linkedin_url,
                'x' => $settings->x_url,
                'youtube' => $settings->youtube_url,
                'tiktok' => $settings->tiktok_url,
            ]),
            'footer_text' => $settings->footer_text,
            'title_separator' => $settings->title_separator ?: '|',
            'whatsapp_button' => $settings->whatsapp_button && $settings->whatsappUrl() !== null,
            'maintenance_message' => $settings->maintenance_message,
            'business' => [
                'type' => $settings->business_type ?: 'Organization',
                'legal_name' => $settings->legal_name,
                'tax_id' => $settings->tax_id,
                'opening_hours' => array_values(array_filter(
                    $settings->opening_hours,
                    fn ($row): bool => is_array($row) && filled($row['days'] ?? null) && filled($row['hours'] ?? null),
                )),
                'map_embed_url' => str_starts_with((string) $settings->map_embed_url, 'https://') ? $settings->map_embed_url : null,
                'latitude' => is_numeric($settings->latitude) ? (float) $settings->latitude : null,
                'longitude' => is_numeric($settings->longitude) ? (float) $settings->longitude : null,
            ],
        ];
    }

    /**
     * Default share image: the 1200 × 630 JPG variant when it exists, otherwise the original file.
     *
     * @return array{og_image: string|null, og_image_width: int|null, og_image_height: int|null}
     */
    private function ogImageProps(SiteSettings $settings): array
    {
        $image = ImageVariants::payload($settings->default_og_image);

        if (! $image) {
            return ['og_image' => null, 'og_image_width' => null, 'og_image_height' => null];
        }

        $hasVariant = $image['srcset'] !== null;

        return [
            'og_image' => $image['og'],
            'og_image_width' => $hasVariant ? ImageVariants::OG_WIDTH : $image['width'],
            'og_image_height' => $hasVariant ? ImageVariants::OG_HEIGHT : $image['height'],
        ];
    }

    /**
     * Admin SEO overrides for the current path, or null.
     *
     * @return array<string, mixed>|null
     */
    private function pageSeoProps(Request $request): ?array
    {
        $page = rescue(fn () => PageSeo::forPath($request->path()), null, false);

        if (! $page) {
            return null;
        }

        $image = $page->og_image ? ImageVariants::payload($page->og_image) : null;

        return [
            'title' => $page->title,
            'description' => $page->description,
            'image' => $image,
            'canonical' => $page->canonical_url,
            'noindex' => $page->noindex,
        ];
    }

    /**
     * Absolute URL without query string; paginated lists keep ?page=N (N > 1)
     * so every page of the list is indexable on its own.
     */
    private function canonicalUrl(Request $request): string
    {
        $page = (int) $request->query('page', 1);

        return $page > 1 ? $request->url().'?page='.$page : $request->url();
    }
}
