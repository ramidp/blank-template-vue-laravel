/**
 * `sizes` values for responsive images: how wide each image is shown at each breakpoint
 * (768px Tablet, 980px Small Desktop, 1280px Desktop; container max 1200px).
 * Update them when a layout changes, so the browser keeps downloading the right version.
 */
export const imageSizes = {
    // Hero: full width on Mobile/Tablet, about 45% of the container from Small Desktop
    hero: '(min-width: 1280px) 540px, (min-width: 980px) 45vw, (min-width: 768px) 560px, 100vw',

    // Cards in a 1 / 2 / 3 column grid (posts)
    cardThirds: '(min-width: 1280px) 384px, (min-width: 980px) 31vw, (min-width: 768px) 46vw, 100vw',

    // Cards in a 1 / 2 / 4 column grid (services)
    cardQuarters: '(min-width: 1280px) 282px, (min-width: 768px) 46vw, 100vw',

    // Team photos: 2 / 2 / 3 / 4 columns
    team: '(min-width: 1280px) 282px, (min-width: 980px) 31vw, 46vw',

    // Article cover inside the narrow container (760px)
    article: '(min-width: 800px) 760px, 100vw',

    // Small avatars (48px, 2x for retina)
    avatar: '96px',
};
