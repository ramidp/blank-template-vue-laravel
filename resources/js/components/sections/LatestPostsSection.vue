<script setup>
import { Link } from '@inertiajs/vue3';
import { sections } from '../../data/home';
import PostCard from '../PostCard.vue';
import SectionHeading from '../SectionHeading.vue';

defineProps({
    posts: { type: Array, default: () => [] },
});
</script>

<template>
    <section v-if="posts.length" id="blog" class="section" aria-labelledby="posts-title">
        <div class="container">
            <div class="posts__header">
                <SectionHeading id="posts-title" :eyebrow="sections.posts.eyebrow" :title="sections.posts.title" />
                <Link :href="sections.posts.cta.href" class="btn btn--outline">{{ sections.posts.cta.label }}</Link>
            </div>
            <div class="posts__grid">
                <PostCard v-for="post in posts" :key="post.id" :post="post" />
            </div>
        </div>
    </section>
</template>
