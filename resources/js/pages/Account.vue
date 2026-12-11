<script setup>
import { Link } from '@inertiajs/vue3';
import SeoHead from '../components/SeoHead.vue';
import AppLayout from '../layouts/AppLayout.vue';

defineProps({
    account: { type: Object, required: true },
});
</script>

<template>
    <SeoHead title="Your account" noindex />

    <AppLayout>
        <section class="auth" aria-labelledby="account-title">
            <div class="auth__card card">
                <h1 id="account-title" class="auth__title">Your account</h1>
                <dl class="account__details">
                    <div class="account__row">
                        <dt>Name</dt>
                        <dd>{{ account.name }}</dd>
                    </div>
                    <div class="account__row">
                        <dt>Email</dt>
                        <dd>{{ account.email }}</dd>
                    </div>
                    <div v-if="account.member_since" class="account__row">
                        <dt>Member since</dt>
                        <dd>{{ account.member_since }}</dd>
                    </div>
                </dl>
                <Link href="/logout" method="post" as="button" class="btn btn--outline btn--block">Log out</Link>
            </div>
        </section>
    </AppLayout>
</template>
