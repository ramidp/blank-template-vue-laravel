<script setup>
import { computed } from 'vue';

/**
 * Responsive image with a grayscale placeholder when empty.
 *
 * `image` is the payload built by App\Support\ImageVariants:
 *   { src, srcset, width, height, alt, og }
 * (srcset holds WebP versions at 480/768/1024/1440/1920 px), or a plain URL string.
 *
 * `sizes` must describe how wide the image is shown at each breakpoint,
 * so the browser downloads the smallest version that looks sharp.
 *
 * `eager` is only for the LCP image (hero, post cover): no lazy loading and high fetch priority.
 */
const props = defineProps({
    image: { type: [Object, String], default: null },
    alt: { type: String, default: '' },
    ratio: { type: String, default: '4 / 3' },
    sizes: { type: String, default: '100vw' },
    label: { type: String, default: 'Image' },
    eager: { type: Boolean, default: false },
    width: { type: Number, default: 800 },
    height: { type: Number, default: 600 },
});

const isObject = computed(() => props.image !== null && typeof props.image === 'object');
const src = computed(() => (isObject.value ? props.image.src : props.image));
const srcset = computed(() => (isObject.value ? props.image.srcset : null));
const altText = computed(() => (isObject.value && props.image.alt) || props.alt);
const w = computed(() => (isObject.value && props.image.width) || props.width);
const h = computed(() => (isObject.value && props.image.height) || props.height);
</script>

<template>
    <div class="media" :style="{ aspectRatio: ratio }">
        <img
            v-if="src"
            class="media__img"
            :src="src"
            :srcset="srcset || undefined"
            :sizes="srcset ? sizes : undefined"
            :alt="altText"
            :width="w"
            :height="h"
            :loading="eager ? 'eager' : 'lazy'"
            :fetchpriority="eager ? 'high' : undefined"
            :decoding="eager ? undefined : 'async'"
        />
        <div v-else class="media__placeholder" role="img" :aria-label="altText || label">
            <svg class="media__icon" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 5h16v14H4z" fill="none" stroke="currentColor" stroke-width="1.5" />
                <path d="m4 16 5-5 4 4 3-3 4 4" fill="none" stroke="currentColor" stroke-width="1.5" />
                <circle cx="15.5" cy="9" r="1.5" fill="currentColor" />
            </svg>
            <span class="media__label">{{ label }}</span>
        </div>
    </div>
</template>
