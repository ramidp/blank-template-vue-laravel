<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

/**
 * Captcha for public forms: Cloudflare Turnstile (visible widget) or Google reCAPTCHA v3 (invisible).
 * Provider and site key come from Filament > Settings > Site > Forms (shared `captcha` prop).
 * Renders nothing when the captcha is off.
 *
 * Usage: pass the useForm() object (with a `captcha_token` field), call `await captcha.value?.prepare()`
 * right before form.post(), and `captcha.value?.reset()` after the request finishes.
 */
const props = defineProps({
    form: { type: Object, required: true },
    // reCAPTCHA v3 action name, shown in the Google admin console
    action: { type: String, default: 'submit' },
});

const page = usePage();
const config = computed(() => page.props.captcha || { provider: 'none' });
const enabled = computed(() => ['turnstile', 'recaptcha'].includes(config.value.provider) && config.value.site_key);

const container = ref(null);
let widgetId = null;

const scripts = {
    turnstile: 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit',
    recaptcha: (key) => `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(key)}`,
};

/**
 * Load a provider script once per page, resolve when it is ready.
 */
function loadScript(src, globalName) {
    return new Promise((resolve, reject) => {
        if (window[globalName]) {
            resolve(window[globalName]);
            return;
        }

        let script = document.querySelector(`script[data-captcha="${globalName}"]`);

        if (!script) {
            script = document.createElement('script');
            script.src = src;
            script.async = true;
            script.defer = true;
            script.dataset.captcha = globalName;
            document.head.appendChild(script);
        }

        script.addEventListener('error', reject, { once: true });

        // Both libraries set their global after the script runs; poll briefly until it exists
        const started = Date.now();
        const timer = setInterval(() => {
            if (window[globalName]) {
                clearInterval(timer);
                resolve(window[globalName]);
            } else if (Date.now() - started > 10000) {
                clearInterval(timer);
                reject(new Error('Captcha script did not load'));
            }
        }, 100);
    });
}

onMounted(async () => {
    if (!enabled.value) {
        return;
    }

    try {
        if (config.value.provider === 'turnstile') {
            const turnstile = await loadScript(scripts.turnstile, 'turnstile');

            widgetId = turnstile.render(container.value, {
                sitekey: config.value.site_key,
                theme: 'light',
                callback: (token) => {
                    props.form.captcha_token = token;
                },
                'expired-callback': () => {
                    props.form.captcha_token = '';
                },
            });
        } else {
            await loadScript(scripts.recaptcha(config.value.site_key), 'grecaptcha');
        }
    } catch {
        // If the provider is blocked, the server answers with a captcha error the visitor can read
    }
});

onBeforeUnmount(() => {
    if (widgetId !== null && window.turnstile) {
        window.turnstile.remove(widgetId);
    }
});

/**
 * Get a fresh token right before submitting (reCAPTCHA v3 tokens last two minutes).
 */
async function prepare() {
    if (!enabled.value || config.value.provider !== 'recaptcha' || !window.grecaptcha) {
        return;
    }

    await new Promise((resolve) => window.grecaptcha.ready(resolve));
    props.form.captcha_token = await window.grecaptcha.execute(config.value.site_key, { action: props.action });
}

/**
 * Turnstile tokens are single use: get a new one after every submit.
 */
function reset() {
    props.form.captcha_token = '';

    if (widgetId !== null && window.turnstile) {
        window.turnstile.reset(widgetId);
    }
}

defineExpose({ prepare, reset });
</script>

<template>
    <div v-if="enabled" class="captcha">
        <div v-if="config.provider === 'turnstile'" ref="container" class="captcha__widget"></div>
        <p v-else class="captcha__notice">
            Protected by reCAPTCHA. Google's
            <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">Privacy Policy</a>
            and
            <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer">Terms</a>
            apply.
        </p>
        <p v-if="form.errors.captcha_token" class="field__error" role="alert">{{ form.errors.captcha_token }}</p>
    </div>
</template>
