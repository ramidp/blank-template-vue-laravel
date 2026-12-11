<script setup>
import { sections } from '../../data/home';
import SectionHeading from '../SectionHeading.vue';
import ServiceCard from '../ServiceCard.vue';

defineProps({
    services: { type: Array, default: () => [] },
});
</script>

<template>
    <section v-if="services.length" id="services" class="section" aria-labelledby="services-title">
        <div class="container">
            <SectionHeading id="services-title" v-bind="sections.services" />
            <div class="services__grid">
                <ServiceCard v-for="(service, index) in services" :key="service.id" :service="service" :index="index" />
            </div>
        </div>
    </section>
</template>
