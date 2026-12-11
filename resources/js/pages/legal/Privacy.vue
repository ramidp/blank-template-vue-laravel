<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import SeoHead from '../../components/SeoHead.vue';
import AppLayout from '../../layouts/AppLayout.vue';

const page = usePage();
const site = computed(() => page.props.site || {});
</script>

<template>
    <SeoHead title="Privacy policy" description="How we collect, use and protect your data." />

    <AppLayout>
        <article class="legal container container--narrow">
            <h1 class="legal__title">Privacy policy</h1>
            <p class="legal__notice">Placeholder text. Have this page reviewed by a lawyer before launch.</p>

            <div class="prose">
                <h2>Who we are</h2>
                <p>{{ site.name }} operates this website. Contact: {{ site.contact?.email }}.</p>

                <h2>Data we collect</h2>
                <ul>
                    <li><strong>Contact form:</strong> name, email, optional phone and your message.</li>
                    <li><strong>Newsletter:</strong> your email address.</li>
                    <li><strong>Account:</strong> name, email and an encrypted password.</li>
                    <li><strong>Lead source:</strong> the campaign that brought you (UTM parameters, ad click IDs, referring site and first page visited), saved with your form submission.</li>
                </ul>

                <h2>Cookies and tracking</h2>
                <p>
                    With your consent we use Google Tag Manager to load analytics and advertising tools
                    (list the tools configured in GTM here, for example Google Analytics 4 and Meta Pixel).
                    Nothing is loaded until you accept the cookie banner.
                </p>
                <p>You can change your choice at any time with the "Cookie settings" link in the footer.</p>

                <h2>How we use your data</h2>
                <p>To reply to your messages, send the newsletter you asked for, manage your account and measure our campaigns.</p>

                <h2>Your rights</h2>
                <p>You can ask to access, correct or delete your data by writing to {{ site.contact?.email }}.</p>
            </div>
        </article>
    </AppLayout>
</template>
