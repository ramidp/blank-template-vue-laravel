<script setup>
import { imageSizes } from '../data/imageSizes';
import MediaImage from './MediaImage.vue';

defineProps({
    member: { type: Object, required: true },
});
</script>

<template>
    <article class="team-card">
        <MediaImage v-if="member.photo" :image="member.photo" ratio="1 / 1" :sizes="imageSizes.team" class="team-card__photo" />
        <div v-else class="team-card__initials" aria-hidden="true">{{ member.initials }}</div>
        <h3 class="team-card__name">{{ member.name }}</h3>
        <p class="team-card__role">{{ member.role }}</p>
        <p v-if="member.bio" class="team-card__bio">{{ member.bio }}</p>
        <a
            v-if="member.linkedin_url"
            :href="member.linkedin_url"
            class="team-card__link"
            target="_blank"
            rel="noopener noreferrer"
        >
            LinkedIn<span class="visually-hidden"> profile of {{ member.name }}</span>
        </a>
    </article>
</template>
