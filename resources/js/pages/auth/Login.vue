<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import SeoHead from '../../components/SeoHead.vue';
import AppLayout from '../../layouts/AppLayout.vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        preserveScroll: true,
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <SeoHead title="Log in" noindex />

    <AppLayout>
        <section class="auth" aria-labelledby="login-title">
            <div class="auth__card card">
                <h1 id="login-title" class="auth__title">Log in</h1>
                <p class="auth__text">Welcome back. Enter your details to continue.</p>

                <form class="form" novalidate @submit.prevent="submit">
                    <div class="field">
                        <label for="login-email" class="field__label">Email</label>
                        <input
                            id="login-email"
                            v-model="form.email"
                            type="email"
                            class="field__input"
                            autocomplete="email"
                            required
                            :aria-invalid="form.errors.email ? 'true' : 'false'"
                            :aria-describedby="form.errors.email ? 'login-email-error' : undefined"
                        />
                        <p v-if="form.errors.email" id="login-email-error" class="field__error">{{ form.errors.email }}</p>
                    </div>

                    <div class="field">
                        <label for="login-password" class="field__label">Password</label>
                        <input
                            id="login-password"
                            v-model="form.password"
                            type="password"
                            class="field__input"
                            autocomplete="current-password"
                            required
                            :aria-invalid="form.errors.password ? 'true' : 'false'"
                            :aria-describedby="form.errors.password ? 'login-password-error' : undefined"
                        />
                        <p v-if="form.errors.password" id="login-password-error" class="field__error">{{ form.errors.password }}</p>
                    </div>

                    <label class="checkbox">
                        <input v-model="form.remember" type="checkbox" class="checkbox__input" />
                        <span>Remember me</span>
                    </label>

                    <button type="submit" class="btn btn--primary btn--block" :disabled="form.processing">
                        {{ form.processing ? 'Logging in…' : 'Log in' }}
                    </button>
                </form>

                <p class="auth__switch">No account yet? <Link href="/register">Create one</Link></p>
            </div>
        </section>
    </AppLayout>
</template>
