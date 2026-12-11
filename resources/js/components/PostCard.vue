<script setup>
import { Link } from '@inertiajs/vue3';
import { imageSizes } from '../data/imageSizes';
import MediaImage from './MediaImage.vue';

defineProps({
    post: { type: Object, required: true },
    headingLevel: { type: String, default: 'h3' },
});
</script>

<template>
    <article class="post-card">
        <Link :href="`/blog/${post.slug}`" class="post-card__media-link" tabindex="-1" aria-hidden="true">
            <MediaImage :image="post.cover" :alt="post.title" ratio="16 / 10" :sizes="imageSizes.cardThirds" label="Cover image" />
        </Link>
        <div class="post-card__body">
            <time v-if="post.published_at" class="post-card__date" :datetime="post.published_at">{{ post.published_label }}</time>
            <component :is="headingLevel" class="post-card__title">
                <Link :href="`/blog/${post.slug}`">{{ post.title }}</Link>
            </component>
            <p v-if="post.excerpt" class="post-card__excerpt">{{ post.excerpt }}</p>
        </div>
    </article>
</template>
