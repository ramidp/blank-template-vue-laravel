<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { sections } from '../../data/home';
import { track } from '../../lib/tracking';
import CaptchaField from '../CaptchaField.vue';
import HoneypotFields from '../HoneypotFields.vue';

const page = usePage();
const success = computed(() => page.props.flash?.newsletter_success);

const form = useForm({
    newsletter_email: '',
    website: '',
    form_started_at: 0,
    captcha_token: '',
});

const captcha = ref(null);

async function submit() {
    await captcha.value?.prepare();

    form.post('/newsletter', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('newsletter_email');
            track('sign_up', { form: 'newsletter' });
        },
        onFinish: () => captcha.value?.reset(),
    });
}
</script>

<template>
    <section class="newsletter" aria-labelledby="newsletter-title">
        <div class="container newsletter__inner">
            <div class="newsletter__copy">
                <h2 id="newsletter-title" class="newsletter__title">{{ sections.newsletter.title }}</h2>
                <p class="newsletter__text">{{ sections.newsletter.text }}</p>
            </div>

            <form class="newsletter__form" novalidate @submit.prevent="submit">
                <HoneypotFields :form="form" />

                <div class="newsletter__field">
                    <label for="newsletter-email" class="newsletter__label">Email address</label>
                    <div class="newsletter__controls">
                        <input
                            id="newsletter-email"
                            v-model="form.newsletter_email"
                            type="email"
                            name="newsletter_email"
                            class="field__input newsletter__input"
                            autocomplete="email"
                            required
                            :aria-invalid="form.errors.newsletter_email ? 'true' : 'false'"
                            :aria-describedby="form.errors.newsletter_email ? 'newsletter-email-error' : undefined"
                        />
                        <button type="submit" class="btn btn--light" :disabled="form.processing">
                            {{ form.processing ? 'Subscribing…' : 'Subscribe' }}
                        </button>
                    </div>
                    <p v-if="form.errors.newsletter_email" id="newsletter-email-error" class="field__error field__error--inverse">
                        {{ form.errors.newsletter_email }}
                    </p>
                </div>

                <CaptchaField ref="captcha" :form="form" action="newsletter" />

                <div aria-live="polite">
                    <p v-if="success" class="form__success form__success--inverse">{{ success }}</p>
                </div>
            </form>
        </div>
    </section>
</template>
