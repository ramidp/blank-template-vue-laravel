@php
    // Site settings (Filament > Settings > Site). Null before the settings are migrated.
    $settings = rescue(fn () => app(\App\Settings\SiteSettings::class), null, false);

    // GTM container ID. Empty = no tracking scripts.
    $gtmId = $settings?->gtm_id;

    // Brand color overrides (only valid hex values); empty = grayscale tokens from style.css
    $colorTokens = $settings?->colorTokens() ?? [];

    // Versioned URL (?v=<file time>): browsers cache the CSS for a year and get the new file after every change
    $css = fn (string $file) => asset('css/'.$file).'?v='.(@filemtime(public_path('css/'.$file)) ?: '1');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @if ($gtmId)
        {{-- Consent Mode default: everything denied until the visitor accepts the cookie banner --}}
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('consent', 'default', {
                ad_storage: 'denied',
                analytics_storage: 'denied',
                ad_user_data: 'denied',
                ad_personalization: 'denied',
                wait_for_update: 500
            });
            try {
                if (localStorage.getItem('cookie_consent') === 'granted') {
                    gtag('consent', 'update', {
                        ad_storage: 'granted',
                        analytics_storage: 'granted',
                        ad_user_data: 'granted',
                        ad_personalization: 'granted'
                    });
                }
            } catch (e) {}
        </script>

        {{-- Google Tag Manager --}}
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','{{ $gtmId }}');</script>
    @endif

    {{--
        Site styles served from public/css (global first, then page files).
        All files are linked on every page on purpose: Inertia changes pages without reloading,
        so a stylesheet added later would paint the new page unstyled for a moment.
        Keep page files small; they are cached for a year (see public/.htaccess).
    --}}
    <link rel="stylesheet" href="{{ $css('style.css') }}">
    <link rel="stylesheet" href="{{ $css('home.css') }}">
    <link rel="stylesheet" href="{{ $css('blog.css') }}">
    <link rel="stylesheet" href="{{ $css('auth.css') }}">
    <link rel="stylesheet" href="{{ $css('legal.css') }}">

    @if ($colorTokens)
        {{-- Brand colors from Settings > Site > Brand (override the grayscale tokens) --}}
        <style>:root { @foreach ($colorTokens as $token => $value){{ $token }}: {{ $value }}; @endforeach }</style>
    @endif

    {{-- Ownership verification for Search Console, Bing and Meta (Settings > Site > SEO) --}}
    @if (filled($settings?->google_site_verification))
        <meta name="google-site-verification" content="{{ $settings->google_site_verification }}">
    @endif
    @if (filled($settings?->bing_site_verification))
        <meta name="msvalidate.01" content="{{ $settings->bing_site_verification }}">
    @endif
    @if (filled($settings?->facebook_domain_verification))
        <meta name="facebook-domain-verification" content="{{ $settings->facebook_domain_verification }}">
    @endif

    {{-- Vue app bundle (Vite) --}}
    @vite('resources/js/app.js')

    {{-- <title> and meta tags rendered by each page's <Head> component --}}
    @inertiaHead

    {{-- Custom scripts from Settings > Site > Tracking (admin-only field, printed as is) --}}
    {!! $settings?->head_scripts !!}
</head>
<body>
    @if ($gtmId)
        {{-- Google Tag Manager (noscript) --}}
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    {{-- Root element where Inertia mounts (or hydrates, with SSR) the Vue app --}}
    @inertia

    {{-- Custom scripts from Settings > Site > Tracking (admin-only field, printed as is) --}}
    {!! $settings?->body_scripts !!}
</body>
</html>
