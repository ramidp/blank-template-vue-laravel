<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import MediaImage from '../../components/MediaImage.vue';
import PostCard from '../../components/PostCard.vue';
import SeoHead from '../../components/SeoHead.vue';
import AppLayout from '../../layouts/AppLayout.vue';
import { imageSizes } from '../../data/imageSizes';

const props = defineProps({
    post: { type: Object, required: true },
    related: { type: Array, default: () => [] },
});

const page = usePage();

const jsonLd = computed(() =>
    JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'Article',
        headline: props.post.title,
        description: props.post.meta_description || props.post.excerpt,
        datePublished: props.post.published_iso,
        dateModified: props.post.updated_iso || props.post.published_iso,
        mainEntityOfPage: page.props.url,
        ...(props.post.cover ? { image: [props.post.cover.og, props.post.cover.src] } : {}),
        publisher: {
            '@type': 'Organization',
            name: page.props.site?.name,
            ...(page.props.site?.logo ? { logo: { '@type': 'ImageObject', url: page.props.site.logo } } : {}),
        },
    }).replace(/</g, '\\u003c'),
);
</script>

<template>
    <SeoHead
        :title="post.meta_title || post.title"
        :description="post.meta_description || post.excerpt"
        :image="post.cover"
        :canonical="post.canonical_url || ''"
        :noindex="post.noindex"
        type="article"
    >
        <link
            v-if="post.cover"
            head-key="preload-cover"
            rel="preload"
            as="image"
            :href="post.cover.src"
            :imagesrcset="post.cover.srcset || undefined"
            :imagesizes="post.cover.srcset ? imageSizes.article : undefined"
            fetchpriority="high"
        />
        <component :is="'script'" head-key="jsonld" type="application/ld+json">{{ jsonLd }}</component>
    </SeoHead>

    <AppLayout>
        <article class="article">
            <header class="article__header container container--narrow">
                <Link href="/blog" class="article__back">← All posts</Link>
                <h1 class="article__title">{{ post.title }}</h1>
                <time v-if="post.published_at" class="article__date" :datetime="post.published_at">{{ post.published_label }}</time>
            </header>

            <div class="container container--narrow">
                <MediaImage
                    :image="post.cover"
                    :alt="post.title"
                    ratio="16 / 9"
                    :sizes="imageSizes.article"
                    label="Cover image"
                    eager
                    class="article__cover"
                />
                <!-- Admin-authored HTML from Filament's rich editor (never visitor input) -->
                <div class="prose" v-html="post.body" />
            </div>
        </article>

        <section v-if="related.length" class="section section--surface" aria-labelledby="related-title">
            <div class="container">
                <h2 id="related-title" class="section-title">More posts</h2>
                <div class="posts__grid">
                    <PostCard v-for="item in related" :key="item.id" :post="item" />
                </div>
            </div>
        </section>
    </AppLayout>
</template>
