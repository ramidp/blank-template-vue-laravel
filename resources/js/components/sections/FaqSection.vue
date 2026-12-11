<script setup>
import { ref } from 'vue';
import { sections } from '../../data/home';
import SectionHeading from '../SectionHeading.vue';

defineProps({
    faqs: { type: Array, default: () => [] },
});

// One open item at a time; null = all closed
const openId = ref(null);

function toggle(id) {
    openId.value = openId.value === id ? null : id;
}
</script>

<template>
    <section v-if="faqs.length" id="faq" class="section section--surface" aria-labelledby="faq-title">
        <div class="container faq__layout">
            <SectionHeading id="faq-title" v-bind="sections.faq" />

            <div class="faq__list">
                <div v-for="faq in faqs" :key="faq.id" class="faq__item" :class="{ 'is-open': openId === faq.id }">
                    <h3 class="faq__question">
                        <button
                            :id="`faq-button-${faq.id}`"
                            type="button"
                            class="faq__button"
                            :aria-expanded="openId === faq.id ? 'true' : 'false'"
                            :aria-controls="`faq-panel-${faq.id}`"
                            @click="toggle(faq.id)"
                        >
                            <span>{{ faq.question }}</span>
                            <span class="faq__icon" aria-hidden="true"></span>
                        </button>
                    </h3>
                    <div
                        :id="`faq-panel-${faq.id}`"
                        class="faq__answer"
                        role="region"
                        :aria-labelledby="`faq-button-${faq.id}`"
                        :hidden="openId !== faq.id"
                    >
                        <p>{{ faq.answer }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
