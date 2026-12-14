<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import SeoHead from '../components/SeoHead.vue';
import AboutSection from '../components/sections/AboutSection.vue';
import ContactSection from '../components/sections/ContactSection.vue';
import FaqSection from '../components/sections/FaqSection.vue';
import HeroSection from '../components/sections/HeroSection.vue';
import LatestPostsSection from '../components/sections/LatestPostsSection.vue';
import NewsletterSection from '../components/sections/NewsletterSection.vue';
import ServicesSection from '../components/sections/ServicesSection.vue';
import TestimonialsSection from '../components/sections/TestimonialsSection.vue';
import AppLayout from '../layouts/AppLayout.vue';
import { imageSizes } from '../data/imageSizes';

const props = defineProps({
    services: { type: Array, default: () => [] },
    testimonials: { type: Array, default: () => [] },
    faqs: { type: Array, default: () => [] },
    team: { type: Array, default: () => [] },
    latestPosts: { type: Array, default: () => [] },
});

const page = usePage();
const site = computed(() => page.props.site || {});

// Structured data: Organization / LocalBusiness (type set in Settings > Site > Business) + FAQPage
const jsonLd = computed(() => {
    const business = site.value.business || {};
    const isPlace = business.type && business.type !== 'Organization';

    const graph = [
        {
            '@type': business.type || 'Organization',
            name: site.value.name,
            url: page.props.url,
            ...(business.legal_name ? { legalName: business.legal_name } : {}),
            ...(business.tax_id ? { taxID: business.tax_id } : {}),
            ...(site.value.logo ? { logo: site.value.logo } : {}),
            ...(site.value.og_image ? { image: site.value.og_image } : {}),
            ...(site.value.contact?.email ? { email: site.value.contact.email } : {}),
            ...(site.value.contact?.phone ? { telephone: site.value.contact.phone } : {}),
            ...(site.value.contact?.address ? { address: { '@type': 'PostalAddress', streetAddress: site.value.contact.address } } : {}),
            ...(isPlace && business.latitude !== null && business.longitude !== null
                ? { geo: { '@type': 'GeoCoordinates', latitude: business.latitude, longitude: business.longitude } }
                : {}),
            ...(Object.keys(site.value.social || {}).length ? { sameAs: Object.values(site.value.social) } : {}),
        },
    ];

    if (props.faqs.length) {
        graph.push({
            '@type': 'FAQPage',
            mainEntity: props.faqs.map((faq) => ({
                '@type': 'Question',
                name: faq.question,
                acceptedAnswer: { '@type': 'Answer', text: faq.answer },
            })),
        });
    }

    return JSON.stringify({ '@context': 'https://schema.org', '@graph': graph }).replace(/</g, '\\u003c');
});
</script>

<template>
    <SeoHead :title="site.tagline || ''">
        <!-- LCP: preload the hero with the same srcset/sizes as the <img>, so the browser fetches one file only -->
        <link
            v-if="site.hero_image"
            head-key="preload-hero"
            rel="preload"
            as="image"
            :href="site.hero_image.src"
            :imagesrcset="site.hero_image.srcset || undefined"
            :imagesizes="site.hero_image.srcset ? imageSizes.hero : undefined"
            fetchpriority="high"
        />
        <component :is="'script'" head-key="jsonld" type="application/ld+json">{{ jsonLd }}</component>
    </SeoHead>

    <AppLayout>
        <HeroSection />
        <ServicesSection :services="services" />
        <AboutSection :team="team" />
        <TestimonialsSection :testimonials="testimonials" />
        <FaqSection :faqs="faqs" />
        <LatestPostsSection :posts="latestPosts" />
        <ContactSection />
        <NewsletterSection />
    </AppLayout>
</template>
