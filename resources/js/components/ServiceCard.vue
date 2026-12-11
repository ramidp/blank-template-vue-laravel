<script setup>
import { imageSizes } from '../data/imageSizes';
import MediaImage from './MediaImage.vue';

defineProps({
    service: { type: Object, required: true },
    index: { type: Number, default: 0 },
});
</script>

<template>
    <article class="service-card">
        <MediaImage v-if="service.image" :image="service.image" ratio="16 / 10" :sizes="imageSizes.cardQuarters" class="service-card__media" />
        <span v-else class="service-card__number" aria-hidden="true">{{ String(index + 1).padStart(2, '0') }}</span>
        <h3 class="service-card__title">{{ service.title }}</h3>
        <p class="service-card__text">{{ service.description }}</p>
    </article>
</template>
