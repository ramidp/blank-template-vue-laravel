<script setup>
defineProps({
    testimonial: { type: Object, required: true },
});
</script>

<template>
    <figure class="testimonial-card">
        <p v-if="testimonial.rating" class="testimonial-card__rating">
            <span aria-hidden="true">{{ '★'.repeat(testimonial.rating) }}{{ '☆'.repeat(5 - testimonial.rating) }}</span>
            <span class="visually-hidden">Rated {{ testimonial.rating }} out of 5</span>
        </p>
        <blockquote class="testimonial-card__quote">
            <p>“{{ testimonial.quote }}”</p>
        </blockquote>
        <figcaption class="testimonial-card__author">
            <img
                v-if="testimonial.avatar"
                :src="testimonial.avatar.src"
                :srcset="testimonial.avatar.srcset || undefined"
                :sizes="testimonial.avatar.srcset ? '96px' : undefined"
                alt=""
                class="testimonial-card__avatar"
                width="48"
                height="48"
                loading="lazy"
            />
            <span v-else class="testimonial-card__avatar testimonial-card__avatar--initials" aria-hidden="true">
                {{ testimonial.initials }}
            </span>
            <span>
                <span class="testimonial-card__name">{{ testimonial.author_name }}</span>
                <span v-if="testimonial.author_role" class="testimonial-card__role">{{ testimonial.author_role }}</span>
            </span>
        </figcaption>
    </figure>
</template>
