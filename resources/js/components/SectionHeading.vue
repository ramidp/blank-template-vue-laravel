<script setup>
defineProps({
    id: { type: String, required: true },
    eyebrow: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    align: { type: String, default: 'left' },
});
</script>

<template>
    <div class="section-heading" :class="`section-heading--${align}`">
        <p v-if="eyebrow" class="eyebrow">{{ eyebrow }}</p>
        <h2 :id="id" class="section-title">{{ title }}</h2>
        <p v-if="text" class="section-text">{{ text }}</p>
    </div>
</template>
