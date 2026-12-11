<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import SeoHead from '../../components/SeoHead.vue';
import AppLayout from '../../layouts/AppLayout.vue';

const page = usePage();
const site = computed(() => page.props.site || {});
</script>

<template>
    <SeoHead title="Terms of use" description="The terms that apply when you use this website." />

    <AppLayout>
        <article class="legal container container--narrow">
            <h1 class="legal__title">Terms of use</h1>
            <p class="legal__notice">Placeholder text. Have this page reviewed by a lawyer before launch.</p>

            <div class="prose">
                <h2>Using this website</h2>
                <p>By using this website you agree to these terms. If you do not agree, please do not use it.</p>

                <h2>Content</h2>
                <p>All content on this site belongs to {{ site.name }} unless stated otherwise.</p>

                <h2>Accounts</h2>
                <p>You are responsible for keeping your password safe and for activity on your account.</p>

                <h2>Liability</h2>
                <p>The information on this site is provided as is, without warranties of any kind.</p>

                <h2>Contact</h2>
                <p>Questions about these terms: {{ site.contact?.email }}.</p>
            </div>
        </article>
    </AppLayout>
</template>
