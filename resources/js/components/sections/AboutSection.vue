<script setup>
import { sections } from '../../data/home';
import SectionHeading from '../SectionHeading.vue';
import TeamCard from '../TeamCard.vue';

defineProps({
    team: { type: Array, default: () => [] },
});

const about = sections.about;
</script>

<template>
    <section id="about" class="section section--surface" aria-labelledby="about-title">
        <div class="container">
            <div class="about__intro">
                <SectionHeading id="about-title" :eyebrow="about.eyebrow" :title="about.title" :text="about.text" />
                <dl class="about__stats">
                    <div v-for="stat in about.stats" :key="stat.label" class="about__stat">
                        <dt class="about__stat-label">{{ stat.label }}</dt>
                        <dd class="about__stat-value">{{ stat.value }}</dd>
                    </div>
                </dl>
            </div>

            <div v-if="team.length" class="team__grid">
                <TeamCard v-for="member in team" :key="member.id" :member="member" />
            </div>
        </div>
    </section>
</template>
