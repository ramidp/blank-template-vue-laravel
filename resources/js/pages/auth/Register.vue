<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import CaptchaField from '../../components/CaptchaField.vue';
import HoneypotFields from '../../components/HoneypotFields.vue';
import SeoHead from '../../components/SeoHead.vue';
import AppLayout from '../../layouts/AppLayout.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    website: '',
    form_started_at: 0,
    captcha_token: '',
});

const captcha = ref(null);

async function submit() {
    await captcha.value?.prepare();

    form.post('/register', {
        preserveScroll: true,
        onFinish: () => {
            form.reset('password', 'password_confirmation');
            captcha.value?.reset();
        },
    });
}
</script>

<template>
    <SeoHead title="Create an account" noindex />

    <AppLayout>
        <section class="auth" aria-labelledby="register-title">
            <div class="auth__card card">
                <h1 id="register-title" class="auth__title">Create an account</h1>
                <p class="auth__text">It takes less than a minute.</p>

                <form class="form" novalidate @submit.prevent="submit">
                    <HoneypotFields :form="form" />

                    <div class="field">
                        <label for="register-name" class="field__label">Name</label>
                        <input
                            id="register-name"
                            v-model="form.name"
                            type="text"
                            class="field__input"
                            autocomplete="name"
                            required
                            :aria-invalid="form.errors.name ? 'true' : 'false'"
                            :aria-describedby="form.errors.name ? 'register-name-error' : undefined"
                        />
                        <p v-if="form.errors.name" id="register-name-error" class="field__error">{{ form.errors.name }}</p>
                    </div>

                    <div class="field">
                        <label for="register-email" class="field__label">Email</label>
                        <input
                            id="register-email"
                            v-model="form.email"
                            type="email"
                            class="field__input"
                            autocomplete="email"
                            required
                            :aria-invalid="form.errors.email ? 'true' : 'false'"
                            :aria-describedby="form.errors.email ? 'register-email-error' : undefined"
                        />
                        <p v-if="form.errors.email" id="register-email-error" class="field__error">{{ form.errors.email }}</p>
                    </div>

                    <div class="field">
                        <label for="register-password" class="field__label">Password</label>
                        <input
                            id="register-password"
                            v-model="form.password"
                            type="password"
                            class="field__input"
                            autocomplete="new-password"
                            required
                            :aria-invalid="form.errors.password ? 'true' : 'false'"
                            aria-describedby="register-password-hint"
                        />
                        <p id="register-password-hint" class="field__hint">
                            <template v-if="form.errors.password"><span class="field__error">{{ form.errors.password }}</span></template>
                            <template v-else>At least 8 characters.</template>
                        </p>
                    </div>

                    <div class="field">
                        <label for="register-password-confirmation" class="field__label">Confirm password</label>
                        <input
                            id="register-password-confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            class="field__input"
                            autocomplete="new-password"
                            required
                        />
                    </div>

                    <CaptchaField ref="captcha" :form="form" action="register" />

                    <button type="submit" class="btn btn--primary btn--block" :disabled="form.processing">
                        {{ form.processing ? 'Creating account…' : 'Create account' }}
                    </button>
                </form>

                <p class="auth__switch">Already have an account? <Link href="/login">Log in</Link></p>
            </div>
        </section>
    </AppLayout>
</template>
