import { createInertiaApp, router } from '@inertiajs/vue3';
import { trackPageView } from './lib/tracking';

const appName = import.meta.env.VITE_APP_NAME || 'Landing Template';

createInertiaApp({
    // <SeoHead> builds the full title ("Blog | <site name from Site settings>"), so it is used as is
    title: (title) => title || appName,

    // Top loading bar during page visits (grayscale)
    progress: {
        color: '#171717',
    },
});

// Inertia changes pages without full reloads: send a page_view on every navigation.
// router events only fire in the browser, so this is safe during SSR.
if (typeof window !== 'undefined') {
    router.on('navigate', (event) => {
        trackPageView(event.detail.page.url);
    });
}
