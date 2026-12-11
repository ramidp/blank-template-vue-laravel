<script setup>
import { Link } from '@inertiajs/vue3';
import { nextTick, onMounted, ref } from 'vue';
import { applyConsent, getConsent, setConsent } from '../lib/tracking';

const isVisible = ref(false);
const acceptButton = ref(null);

onMounted(() => {
    const stored = getConsent();

    if (stored) {
        applyConsent(stored);
    } else {
        isVisible.value = true;
    }
});

function choose(value) {
    setConsent(value);
    isVisible.value = false;
}

/**
 * Reopened from the footer "Cookie settings" link.
 */
async function open() {
    isVisible.value = true;
    await nextTick();
    acceptButton.value?.focus();
}

defineExpose({ open });
</script>

<template>
    <div
        v-if="isVisible"
        class="cookie-banner"
        role="dialog"
        aria-modal="false"
        aria-labelledby="cookie-banner-title"
        aria-describedby="cookie-banner-text"
    >
        <div class="container cookie-banner__inner">
            <div class="cookie-banner__copy">
                <h2 id="cookie-banner-title" class="cookie-banner__title">Cookies</h2>
                <p id="cookie-banner-text" class="cookie-banner__text">
                    We use cookies to measure visits and improve our ads, only if you accept.
                    <Link href="/privacy">Privacy policy</Link>
                </p>
            </div>
            <div class="cookie-banner__actions">
                <button type="button" class="btn btn--outline btn--sm" @click="choose('denied')">Reject</button>
                <button ref="acceptButton" type="button" class="btn btn--outline btn--sm" @click="choose('granted')">Accept</button>
            </div>
        </div>
    </div>
</template>
