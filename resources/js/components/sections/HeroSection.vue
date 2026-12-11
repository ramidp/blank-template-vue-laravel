<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { hero } from '../../data/home';
import { imageSizes } from '../../data/imageSizes';
import MediaImage from '../MediaImage.vue';

const page = usePage();
const heroImage = computed(() => page.props.site?.hero_image || null);
</script>

<template>
    <section class="hero" aria-labelledby="hero-title">
        <div class="container hero__inner">
            <div class="hero__copy">
                <p class="eyebrow">{{ hero.eyebrow }}</p>
                <h1 id="hero-title" class="hero__title">{{ hero.title }}</h1>
                <p class="hero__text">{{ hero.text }}</p>
                <div class="hero__actions">
                    <a :href="hero.primaryCta.href" class="btn btn--primary">{{ hero.primaryCta.label }}</a>
                    <a :href="hero.secondaryCta.href" class="btn btn--outline">{{ hero.secondaryCta.label }}</a>
                </div>
                <ul class="hero__highlights">
                    <li v-for="item in hero.highlights" :key="item">{{ item }}</li>
                </ul>
            </div>
            <div class="hero__media">
                <!-- LCP image: never lazy, high priority, preloaded in Home.vue with the same srcset/sizes -->
                <MediaImage
                    :image="heroImage"
                    alt=""
                    ratio="4 / 5"
                    :sizes="imageSizes.hero"
                    label="Hero image"
                    eager
                    :width="960"
                    :height="1200"
                />
            </div>
        </div>
    </section>
</template>
