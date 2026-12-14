<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import SeoHead from '../components/SeoHead.vue';
import { track } from '../lib/tracking';

/**
 * Shown to visitors while "Coming soon" is on (Settings > Site > Brand). Status 503, noindex.
 * No header, footer or forms: only the brand, the message and the contact details.
 */
const page = usePage();
const site = computed(() => page.props.site || {});
</script>

<template>
    <SeoHead title="Coming soon" noindex />

    <main id="content" class="coming-soon">
        <div class="container container--narrow coming-soon__inner">
            <img v-if="site.logo" :src="site.logo" :alt="site.name" class="coming-soon__logo" width="180" height="52" />
            <p v-else class="coming-soon__wordmark">{{ site.name }}</p>

            <h1 class="coming-soon__title">Coming soon</h1>
            <p v-if="site.maintenance_message" class="coming-soon__text">{{ site.maintenance_message }}</p>

            <ul class="coming-soon__contact">
                <li v-if="site.contact?.email">
                    <a :href="`mailto:${site.contact.email}`" @click="track('contact_click', { method: 'email' })">{{ site.contact.email }}</a>
                </li>
                <li v-if="site.contact?.whatsapp">
                    <a :href="site.contact.whatsapp" target="_blank" rel="noopener noreferrer" @click="track('contact_click', { method: 'whatsapp' })">WhatsApp</a>
                </li>
            </ul>
        </div>
    </main>
</template>
