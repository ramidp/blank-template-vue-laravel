<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import SeoHead from '../components/SeoHead.vue';
import AppLayout from '../layouts/AppLayout.vue';

const props = defineProps({
    status: { type: Number, required: true },
});

const messages = {
    403: { title: 'Access denied', text: 'You do not have permission to see this page.' },
    404: { title: 'Page not found', text: 'The page you are looking for does not exist or has moved.' },
    500: { title: 'Something went wrong', text: 'An error occurred on our side. Please try again in a moment.' },
    503: { title: 'Be right back', text: 'We are doing some maintenance. Please check back soon.' },
};

const message = computed(() => messages[props.status] || messages[500]);
</script>

<template>
    <SeoHead :title="message.title" noindex />

    <AppLayout>
        <section class="error-page" aria-labelledby="error-title">
            <div class="container container--narrow">
                <p class="error-page__code">{{ status }}</p>
                <h1 id="error-title" class="error-page__title">{{ message.title }}</h1>
                <p class="error-page__text">{{ message.text }}</p>
                <Link href="/" class="btn btn--primary">Back to home</Link>
            </div>
        </section>
    </AppLayout>
</template>
