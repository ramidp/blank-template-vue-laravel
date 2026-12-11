import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * SEO values for a page, with defaults from Site settings (shared `site` prop).
 * Every URL returned here is absolute (required by Open Graph and JSON-LD).
 *
 * @param {() => { title?: string, description?: string, image?: object|string, type?: string, canonical?: string }} source
 */
export function useSeo(source = () => ({})) {
    const page = usePage();

    return computed(() => {
        const values = source() || {};
        const site = page.props.site || {};

        // A page image can be an image payload ({ og, width, height }) or a plain URL
        const pageImage = values.image && typeof values.image === 'object' ? values.image : null;
        const imageUrl = pageImage ? pageImage.og : values.image || site.og_image || '';
        const hasCropVariant = pageImage?.srcset;

        return {
            title: values.title || '',
            fullTitle: values.title ? `${values.title} | ${site.name}` : site.name,
            description: values.description || site.description || '',
            image: imageUrl,
            imageWidth: pageImage ? (hasCropVariant ? 1200 : pageImage.width) : values.image ? null : site.og_image_width,
            imageHeight: pageImage ? (hasCropVariant ? 630 : pageImage.height) : values.image ? null : site.og_image_height,
            imageAlt: pageImage?.alt || values.title || site.name || '',
            type: values.type || 'website',
            canonical: values.canonical || page.props.url || '',
            siteName: site.name || '',
        };
    });
}
