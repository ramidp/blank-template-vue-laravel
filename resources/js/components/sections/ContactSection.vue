<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { sections } from '../../data/home';
import { track } from '../../lib/tracking';
import CaptchaField from '../CaptchaField.vue';
import HoneypotFields from '../HoneypotFields.vue';
import SectionHeading from '../SectionHeading.vue';

const page = usePage();
const site = computed(() => page.props.site || {});
const success = computed(() => page.props.flash?.contact_success);

const form = useForm({
    name: '',
    email: '',
    phone: '',
    message: '',
    website: '',
    form_started_at: 0,
    captcha_token: '',
});

const captcha = ref(null);

async function submit() {
    await captcha.value?.prepare();

    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('name', 'email', 'phone', 'message');
            track('generate_lead', { form: 'contact' });
        },
        onFinish: () => captcha.value?.reset(),
    });
}

const business = computed(() => site.value.business || {});

const phoneHref = computed(() => (site.value.contact?.phone ? `tel:${site.value.contact.phone.replace(/[^+\d]/g, '')}` : null));
</script>

<template>
    <section id="contact" class="section section--surface" aria-labelledby="contact-title">
        <div class="container contact__layout">
            <div class="contact__info">
                <SectionHeading id="contact-title" v-bind="sections.contact" />
                <ul class="contact__details">
                    <li v-if="site.contact?.email">
                        <span class="contact__label">Email</span>
                        <a :href="`mailto:${site.contact.email}`" @click="track('contact_click', { method: 'email' })">{{ site.contact.email }}</a>
                    </li>
                    <li v-if="phoneHref">
                        <span class="contact__label">Phone</span>
                        <a :href="phoneHref" @click="track('contact_click', { method: 'phone' })">{{ site.contact.phone }}</a>
                    </li>
                    <li v-if="site.contact?.whatsapp">
                        <span class="contact__label">WhatsApp</span>
                        <a :href="site.contact.whatsapp" target="_blank" rel="noopener noreferrer" @click="track('contact_click', { method: 'whatsapp' })">Send a message</a>
                    </li>
                    <li v-if="site.contact?.address">
                        <span class="contact__label">Address</span>
                        <span>{{ site.contact.address }}</span>
                    </li>
                    <li v-if="business.opening_hours?.length">
                        <span class="contact__label">Opening hours</span>
                        <span v-for="row in business.opening_hours" :key="row.days" class="contact__hours">
                            {{ row.days }}: {{ row.hours }}
                        </span>
                    </li>
                </ul>

                <div v-if="business.map_embed_url" class="contact__map">
                    <iframe
                        :src="business.map_embed_url"
                        :title="`Map: ${site.contact?.address || site.name}`"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>

            <form class="form card" novalidate @submit.prevent="submit">
                <HoneypotFields :form="form" />

                <div class="form__row form__row--split">
                    <div class="field">
                        <label for="contact-name" class="field__label">Name</label>
                        <input
                            id="contact-name"
                            v-model="form.name"
                            type="text"
                            class="field__input"
                            autocomplete="name"
                            required
                            :aria-invalid="form.errors.name ? 'true' : 'false'"
                            :aria-describedby="form.errors.name ? 'contact-name-error' : undefined"
                        />
                        <p v-if="form.errors.name" id="contact-name-error" class="field__error">{{ form.errors.name }}</p>
                    </div>

                    <div class="field">
                        <label for="contact-email" class="field__label">Email</label>
                        <input
                            id="contact-email"
                            v-model="form.email"
                            type="email"
                            class="field__input"
                            autocomplete="email"
                            required
                            :aria-invalid="form.errors.email ? 'true' : 'false'"
                            :aria-describedby="form.errors.email ? 'contact-email-error' : undefined"
                        />
                        <p v-if="form.errors.email" id="contact-email-error" class="field__error">{{ form.errors.email }}</p>
                    </div>
                </div>

                <div class="field">
                    <label for="contact-phone" class="field__label">Phone <span class="field__optional">(optional)</span></label>
                    <input
                        id="contact-phone"
                        v-model="form.phone"
                        type="tel"
                        class="field__input"
                        autocomplete="tel"
                        :aria-invalid="form.errors.phone ? 'true' : 'false'"
                        :aria-describedby="form.errors.phone ? 'contact-phone-error' : undefined"
                    />
                    <p v-if="form.errors.phone" id="contact-phone-error" class="field__error">{{ form.errors.phone }}</p>
                </div>

                <div class="field">
                    <label for="contact-message" class="field__label">Message</label>
                    <textarea
                        id="contact-message"
                        v-model="form.message"
                        class="field__input field__input--textarea"
                        rows="5"
                        required
                        :aria-invalid="form.errors.message ? 'true' : 'false'"
                        :aria-describedby="form.errors.message ? 'contact-message-error' : undefined"
                    ></textarea>
                    <p v-if="form.errors.message" id="contact-message-error" class="field__error">{{ form.errors.message }}</p>
                </div>

                <CaptchaField ref="captcha" :form="form" action="contact" />

                <button type="submit" class="btn btn--primary btn--block" :disabled="form.processing">
                    {{ form.processing ? 'Sending…' : 'Send message' }}
                </button>

                <div aria-live="polite">
                    <p v-if="success" class="form__success">{{ success }}</p>
                </div>
            </form>
        </div>
    </section>
</template>
