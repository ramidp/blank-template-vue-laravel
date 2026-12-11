@php
    // GTM container ID from Site settings (Filament > Settings > Site). Empty = no tracking scripts.
    $gtmId = rescue(fn () => app(\App\Settings\SiteSettings::class)->gtm_id, null, false);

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

    {{-- Vue app bundle (Vite) --}}
    @vite('resources/js/app.js')

    {{-- <title> and meta tags rendered by each page's <Head> component --}}
    @inertiaHead
</head>
<body>
    @if ($gtmId)
        {{-- Google Tag Manager (noscript) --}}
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    {{-- Root element where Inertia mounts (or hydrates, with SSR) the Vue app --}}
    @inertia
</body>
</html>
