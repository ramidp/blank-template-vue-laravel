/**
 * Google Tag Manager helpers.
 * Every tag (GA4, Meta Pixel, Google Ads...) is configured inside GTM and listens to these events.
 * All functions are no-ops during SSR (no window).
 */

const CONSENT_KEY = 'cookie_consent';

/**
 * Push a custom event to the dataLayer.
 */
export function track(event, params = {}) {
    if (typeof window === 'undefined') {
        return;
    }

    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event, ...params });
}

/**
 * Page view for Inertia navigations (configure GA4 in GTM to use this event).
 */
export function trackPageView(url) {
    if (typeof window === 'undefined') {
        return;
    }

    track('page_view', {
        page_path: url,
        page_title: document.title,
        page_location: window.location.href,
    });
}

/**
 * Consent Mode v2 update through the dataLayer (same signature as gtag()).
 */
function gtag() {
    window.dataLayer = window.dataLayer || [];
    // eslint-disable-next-line prefer-rest-params
    window.dataLayer.push(arguments);
}

/**
 * Read the stored consent choice: 'granted', 'denied' or null when the visitor has not chosen.
 */
export function getConsent() {
    if (typeof window === 'undefined') {
        return null;
    }

    try {
        return window.localStorage.getItem(CONSENT_KEY);
    } catch {
        return null;
    }
}

/**
 * Store the visitor's choice and update Consent Mode.
 */
export function setConsent(value) {
    if (typeof window === 'undefined') {
        return;
    }

    try {
        window.localStorage.setItem(CONSENT_KEY, value);
    } catch {
        // Storage can be unavailable (private mode); the choice then lasts for this page only.
    }

    applyConsent(value);
}

/**
 * Forget the choice so the banner shows again ("Cookie settings" link).
 */
export function clearConsent() {
    if (typeof window === 'undefined') {
        return;
    }

    try {
        window.localStorage.removeItem(CONSENT_KEY);
    } catch {
        // Nothing to clear
    }
}

/**
 * Send the Consent Mode update for a stored or new choice.
 */
export function applyConsent(value) {
    if (typeof window === 'undefined' || !value) {
        return;
    }

    const state = value === 'granted' ? 'granted' : 'denied';

    gtag('consent', 'update', {
        ad_storage: state,
        analytics_storage: state,
        ad_user_data: state,
        ad_personalization: state,
    });

    track('consent_update', { consent: state });
}
