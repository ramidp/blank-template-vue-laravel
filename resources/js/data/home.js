/**
 * Fixed design copy for the home page (stays in code).
 * Content the client edits (services, team, testimonials, FAQs, posts, brand, contact)
 * comes from the database through the controller and the shared `site` prop.
 */

export const navLinks = [
    { label: 'Services', href: '/#services' },
    { label: 'About', href: '/#about' },
    { label: 'Testimonials', href: '/#testimonials' },
    { label: 'FAQ', href: '/#faq' },
    { label: 'Blog', href: '/blog' },
];

export const hero = {
    eyebrow: 'Short category label',
    title: 'A clear headline that says what you do and for whom',
    text: 'One or two sentences that explain the main benefit and remove the biggest doubt. Keep it under 30 words.',
    primaryCta: { label: 'Get in touch', href: '#contact' },
    secondaryCta: { label: 'See services', href: '#services' },
    highlights: ['First proof point', 'Second proof point', 'Third proof point'],
};

export const sections = {
    services: {
        eyebrow: 'Services',
        title: 'What we do',
        text: 'A short introduction to the services. One sentence is enough.',
    },
    about: {
        eyebrow: 'About',
        title: 'The people behind the work',
        text: 'A short paragraph about the company: experience, approach and why customers choose it.',
        stats: [
            { value: '10+', label: 'Years of experience' },
            { value: '200+', label: 'Projects delivered' },
            { value: '98%', label: 'Happy customers' },
        ],
    },
    testimonials: {
        eyebrow: 'Testimonials',
        title: 'What customers say',
    },
    faq: {
        eyebrow: 'FAQ',
        title: 'Frequently asked questions',
        text: 'Answers to the questions we hear most. Anything else? Send us a message.',
    },
    posts: {
        eyebrow: 'Blog',
        title: 'Latest posts',
        cta: { label: 'View all posts', href: '/blog' },
    },
    contact: {
        eyebrow: 'Contact',
        title: 'Tell us about your project',
        text: 'Fill in the form and we will reply within one business day.',
    },
    newsletter: {
        title: 'Get updates in your inbox',
        text: 'One short email a month. Unsubscribe at any time.',
    },
};
