import Alpine from 'alpinejs';

window.seoForm = (initial = {}) => ({
    title: initial.title ?? '',
    slug: initial.slug ?? '',
    seoTitle: initial.seoTitle ?? '',
    metaDescription: initial.metaDescription ?? '',
    content: initial.content ?? '',
    appUrl: initial.appUrl ?? '',
    slugTouched: Boolean(initial.slug),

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

    get previewTitle() {
        return this.seoTitle || this.title || 'Page title';
    },

    get previewUrl() {
        return this.appUrl + '/' + (this.slug || 'your-page-url');
    },

    get urlDisplay() {
        const host = this.appUrl.replace(/^https?:\/\//, '');

        return host + ' › ' + (this.slug || 'your-page-url');
    },

    get previewDescription() {
        if (this.metaDescription) {
            return this.metaDescription;
        }

        if (this.content) {
            return this.content.replace(/\s+/g, ' ').trim().slice(0, 155);
        }

        return 'Add a meta description so visitors see a summary in search results.';
    },
});

window.Alpine = Alpine;

Alpine.start();
