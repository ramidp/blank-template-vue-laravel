import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * SEO values for a page. Priority, field by field:
 * 1. Overrides from Filament > SEO > Pages for this path (shared `page_seo` prop)
 * 2. The values the page passes in code
 * 3. Defaults from Site settings (shared `site` prop)
 * Every URL returned here is absolute (required by Open Graph and JSON-LD).
 *
 * @param {() => { title?: string, description?: string, image?: object|string, type?: string, canonical?: string, noindex?: boolean }} source
 */
export function useSeo(source = () => ({})) {
    const page = usePage();

    return computed(() => {
        const values = source() || {};
        const site = page.props.site || {};
        const override = page.props.page_seo || {};

        const title = override.title || values.title || '';
        const separator = site.title_separator || '|';

        // A page image can be an image payload ({ og, width, height }) or a plain URL
        const image = override.image || values.image;
        const pageImage = image && typeof image === 'object' ? image : null;
        const imageUrl = pageImage ? pageImage.og : image || site.og_image || '';
        const hasCropVariant = pageImage?.srcset;

        return {
            title,
            fullTitle: title ? `${title} ${separator} ${site.name}` : site.name,
            description: override.description || values.description || site.description || '',
            image: imageUrl,
            imageWidth: pageImage ? (hasCropVariant ? 1200 : pageImage.width) : image ? null : site.og_image_width,
            imageHeight: pageImage ? (hasCropVariant ? 630 : pageImage.height) : image ? null : site.og_image_height,
            imageAlt: pageImage?.alt || title || site.name || '',
            type: values.type || 'website',
            canonical: override.canonical || values.canonical || page.props.url || '',
            noindex: Boolean(override.noindex || values.noindex),
            siteName: site.name || '',
        };
    });
}
