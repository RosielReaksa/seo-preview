import Alpine from 'alpinejs';

const stripTags = (text) => String(text ?? '').replace(/<[^>]*>/g, '');
const squish = (text) => String(text ?? '').replace(/\s+/g, ' ').trim();
const limitText = (text, max, suffix = '…') => {
    if (text.length <= max) {
        return text;
    }

    return text.slice(0, max).trimEnd() + suffix;
};
const escapeAttr = (text) =>
    String(text ?? '')
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');

window.seoForm = (initial = {}) => ({
    title: initial.title ?? '',
    slug: initial.slug ?? '',
    seoTitle: initial.seoTitle ?? '',
    metaDescription: initial.metaDescription ?? '',
    content: initial.content ?? '',
    appUrl: initial.appUrl ?? '',
    slugTouched: Boolean(initial.slug),
    device: 'desktop',

    init() {
        this.$watch('title', (value) => {
            if (this.slugTouched) {
                return;
            }

            this.slug = value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        });
    },

    get rawTitle() {
        return squish(this.seoTitle) || squish(this.title);
    },

    get fallbackContentDescription() {
        const cleaned = squish(stripTags(this.content));

        if (!cleaned) {
            return '';
        }

        return limitText(cleaned, 155, '...');
    },

    get rawDescription() {
        const explicit = squish(this.metaDescription);

        return explicit || this.fallbackContentDescription;
    },

    get effectiveTitleLength() {
        return this.rawTitle.length;
    },

    get effectiveDescriptionLength() {
        return this.rawDescription.length;
    },

    get previewTitle() {
        if (!this.rawTitle) {
            return 'Page title';
        }

        return limitText(this.rawTitle, 60, '…');
    },

    get previewUrl() {
        return this.appUrl + '/' + (this.slug || 'your-page-url');
    },

    get urlDisplay() {
        const host = this.appUrl.replace(/^https?:\/\//, '');

        return host + ' › ' + (this.slug || 'your-page-url');
    },

    get previewDescription() {
        if (!this.rawDescription) {
            return 'Add a meta description so visitors see a summary in search results.';
        }

        return limitText(this.rawDescription, 160, '…');
    },

    get metaTagsHtml() {
        const titleText = escapeAttr(this.rawTitle || 'Page title');
        const descText = escapeAttr(
            this.rawDescription || 'Fresh Cambodian coffee, roasted and brewed every morning in Phnom Penh.'
        );
        const canonical = escapeAttr(this.previewUrl);

        return [
            `<title>${titleText}</title>`,
            `<meta name="description" content="${descText}">`,
            `<link rel="canonical" href="${canonical}">`,
            `<meta property="og:title" content="${titleText}">`,
            `<meta property="og:description" content="${descText}">`,
        ].join('\n');
    },
});

window.Alpine = Alpine;

Alpine.start();
