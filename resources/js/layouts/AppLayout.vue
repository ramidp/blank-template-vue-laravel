<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import CookieConsent from '../components/CookieConsent.vue';
import SiteFooter from '../components/SiteFooter.vue';
import SiteHeader from '../components/SiteHeader.vue';
import WhatsAppButton from '../components/WhatsAppButton.vue';

const page = usePage();
const status = computed(() => page.props.flash?.status);
const cookieConsent = ref(null);
</script>

<template>
    <a href="#content" class="skip-link">Skip to content</a>

    <SiteHeader />

    <div class="flash-region" aria-live="polite">
        <p v-if="status" class="container flash">{{ status }}</p>
    </div>

    <main id="content" tabindex="-1">
        <slot />
    </main>

    <SiteFooter @open-cookie-settings="cookieConsent?.open()" />

    <WhatsAppButton />

    <CookieConsent ref="cookieConsent" />
</template>
