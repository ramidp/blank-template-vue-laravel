<script setup>
import { sections } from '../../data/home';
import SectionHeading from '../SectionHeading.vue';
import TestimonialCard from '../TestimonialCard.vue';

defineProps({
    testimonials: { type: Array, default: () => [] },
});
</script>

<template>
    <section v-if="testimonials.length" id="testimonials" class="section" aria-labelledby="testimonials-title">
        <div class="container">
            <SectionHeading id="testimonials-title" v-bind="sections.testimonials" align="center" />
            <div class="testimonials__grid">
                <TestimonialCard v-for="testimonial in testimonials" :key="testimonial.id" :testimonial="testimonial" />
            </div>
        </div>
    </section>
</template>
