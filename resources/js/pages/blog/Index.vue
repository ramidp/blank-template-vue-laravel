<script setup>
import { Link } from '@inertiajs/vue3';
import PostCard from '../../components/PostCard.vue';
import SeoHead from '../../components/SeoHead.vue';
import AppLayout from '../../layouts/AppLayout.vue';

defineProps({
    // Laravel paginator: { data, links, current_page, last_page, ... }
    posts: { type: Object, required: true },
});
</script>

<template>
    <SeoHead title="Blog" description="News, guides and updates." />

    <AppLayout>
        <section class="page-hero" aria-labelledby="blog-title">
            <div class="container">
                <p class="eyebrow">Blog</p>
                <h1 id="blog-title" class="page-hero__title">Latest posts</h1>
                <p class="page-hero__text">News, guides and updates.</p>
            </div>
        </section>

        <section class="section section--tight">
            <div class="container">
                <div v-if="posts.data.length" class="posts__grid">
                    <PostCard v-for="post in posts.data" :key="post.id" :post="post" heading-level="h2" />
                </div>
                <p v-else class="empty-state">No posts yet. Check back soon.</p>

                <nav v-if="posts.last_page > 1" class="pagination" aria-label="Pagination">
                    <ul class="pagination__list">
                        <li v-for="link in posts.links" :key="link.label">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                class="pagination__link"
                                :class="{ 'is-active': link.active }"
                                :aria-current="link.active ? 'page' : undefined"
                                preserve-scroll
                            >
                                <span v-html="link.label" />
                            </Link>
                            <span v-else class="pagination__link is-disabled" v-html="link.label" />
                        </li>
                    </ul>
                </nav>
            </div>
        </section>
    </AppLayout>
</template>
