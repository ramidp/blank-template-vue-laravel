<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { navLinks } from '../data/home';
import { track } from '../lib/tracking';

const emit = defineEmits(['open-cookie-settings']);

const page = usePage();
const site = computed(() => page.props.site || {});
const year = new Date().getFullYear();

const socialLabels = {
    instagram: 'Instagram',
    facebook: 'Facebook',
    linkedin: 'LinkedIn',
    x: 'X',
    youtube: 'YouTube',
    tiktok: 'TikTok',
};

const business = computed(() => site.value.business || {});

const phoneHref = computed(() => (site.value.contact?.phone ? `tel:${site.value.contact.phone.replace(/[^+\d]/g, '')}` : null));
</script>

<template>
    <footer class="site-footer">
        <div class="container site-footer__grid">
            <div class="site-footer__brand">
                <img v-if="site.logo" :src="site.logo" :alt="site.name" class="site-footer__logo" width="140" height="40" loading="lazy" />
                <p v-else class="site-footer__wordmark">{{ site.name }}</p>
                <p v-if="site.footer_text || site.tagline" class="site-footer__tagline">{{ site.footer_text || site.tagline }}</p>
            </div>

            <nav class="site-footer__col" aria-label="Footer">
                <h2 class="site-footer__heading">Explore</h2>
                <ul class="site-footer__list">
                    <li v-for="link in navLinks" :key="link.href">
                        <a :href="link.href">{{ link.label }}</a>
                    </li>
                </ul>
            </nav>

            <div class="site-footer__col">
                <h2 class="site-footer__heading">Contact</h2>
                <ul class="site-footer__list">
                    <li v-if="site.contact?.email">
                        <a :href="`mailto:${site.contact.email}`" @click="track('contact_click', { method: 'email' })">{{ site.contact.email }}</a>
                    </li>
                    <li v-if="phoneHref">
                        <a :href="phoneHref" @click="track('contact_click', { method: 'phone' })">{{ site.contact.phone }}</a>
                    </li>
                    <li v-if="site.contact?.whatsapp">
                        <a :href="site.contact.whatsapp" target="_blank" rel="noopener noreferrer" @click="track('contact_click', { method: 'whatsapp' })">WhatsApp</a>
                    </li>
                    <li v-if="site.contact?.address">{{ site.contact.address }}</li>
                </ul>
            </div>

            <div v-if="site.social && Object.keys(site.social).length" class="site-footer__col">
                <h2 class="site-footer__heading">Follow</h2>
                <ul class="site-footer__list">
                    <li v-for="(url, network) in site.social" :key="network">
                        <a :href="url" target="_blank" rel="noopener noreferrer">{{ socialLabels[network] || network }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="container site-footer__bottom">
            <p>
                &copy; {{ year }} {{ business.legal_name || site.name }}. All rights reserved.
                <span v-if="business.tax_id" class="site-footer__tax-id">Tax ID: {{ business.tax_id }}</span>
            </p>
            <ul class="site-footer__legal">
                <li><Link href="/privacy">Privacy</Link></li>
                <li><Link href="/terms">Terms</Link></li>
                <li>
                    <button type="button" class="site-footer__link-button" @click="emit('open-cookie-settings')">
                        Cookie settings
                    </button>
                </li>
            </ul>
        </div>
    </footer>
</template>
