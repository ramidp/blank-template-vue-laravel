<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { useSeo } from '../composables/useSeo';

/**
 * Title, description, canonical, Open Graph and Twitter tags for a page.
 * `image` accepts an image payload from the controller ({ og, width, height, alt, srcset })
 * or an absolute URL; without it, the default share image from Site settings is used.
 * Values set in Filament > SEO > Pages for the current path win over these props.
 */
const props = defineProps({
    title: { type: String, default: '' },
    description: { type: String, default: '' },
    image: { type: [Object, String], default: null },
    type: { type: String, default: 'website' },
    canonical: { type: String, default: '' },
    noindex: { type: Boolean, default: false },
});

const page = usePage();

const seo = useSeo(() => ({
    title: props.title,
    description: props.description,
    image: props.image,
    type: props.type,
    canonical: props.canonical,
    noindex: props.noindex,
}));
</script>

<template>
    <Head :title="seo.fullTitle">
        <meta head-key="description" name="description" :content="seo.description" />
        <link head-key="canonical" rel="canonical" :href="seo.canonical" />
        <meta v-if="seo.noindex" head-key="robots" name="robots" content="noindex, nofollow" />

        <!-- Open Graph -->
        <meta head-key="og:type" property="og:type" :content="seo.type" />
        <meta head-key="og:site_name" property="og:site_name" :content="seo.siteName" />
        <meta head-key="og:locale" property="og:locale" content="en_US" />
        <meta head-key="og:title" property="og:title" :content="seo.fullTitle" />
        <meta head-key="og:description" property="og:description" :content="seo.description" />
        <meta head-key="og:url" property="og:url" :content="seo.canonical" />
        <meta v-if="seo.image" head-key="og:image" property="og:image" :content="seo.image" />
        <meta v-if="seo.image && seo.imageWidth" head-key="og:image:width" property="og:image:width" :content="String(seo.imageWidth)" />
        <meta v-if="seo.image && seo.imageHeight" head-key="og:image:height" property="og:image:height" :content="String(seo.imageHeight)" />
        <meta v-if="seo.image" head-key="og:image:alt" property="og:image:alt" :content="seo.imageAlt" />

        <!-- Twitter / X -->
        <meta head-key="twitter:card" name="twitter:card" :content="seo.image ? 'summary_large_image' : 'summary'" />
        <meta head-key="twitter:title" name="twitter:title" :content="seo.fullTitle" />
        <meta head-key="twitter:description" name="twitter:description" :content="seo.description" />
        <meta v-if="seo.image" head-key="twitter:image" name="twitter:image" :content="seo.image" />

        <link head-key="favicon" rel="icon" :href="page.props.site?.favicon || '/favicon.ico'" />

        <slot />
    </Head>
</template>
