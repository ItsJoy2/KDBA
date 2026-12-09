
(function (window, document) {
    'use strict';

    /**
     * Convert a text value into a URL-friendly slug.
     *
     * @param {string} value
     * @returns {string}
     */
    function generateSlug(value) {
        return String(value || '')
            .normalize('NFKD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/[\s-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    /**
     * Initialize all slug generators on the page.
     *
     * HTML usage:
     * data-slug-source="#title"
     * data-slug-target="#slug"
     */
    function initSlugGenerators() {
        const slugInputs = document.querySelectorAll('[data-slug-source]');

        slugInputs.forEach(function (slugInput) {
            const sourceSelector = slugInput.dataset.slugSource;
            const sourceInput = document.querySelector(sourceSelector);

            if (!sourceInput) {
                return;
            }

            let manuallyEdited = false;
            let lastGeneratedSlug = slugInput.value;

            // Detect manual slug changes.
            slugInput.addEventListener('input', function () {
                manuallyEdited = slugInput.value.trim() !== lastGeneratedSlug;

                // Allow auto-generation again when manually cleared.
                if (slugInput.value.trim() === '') {
                    manuallyEdited = false;
                }
            });

            // Generate slug when source title changes.
            sourceInput.addEventListener('input', function () {
                if (manuallyEdited) {
                    return;
                }

                const slug = generateSlug(sourceInput.value);

                slugInput.value = slug;
                lastGeneratedSlug = slug;
            });
        });
    }

    // Expose reusable functions globally.
    window.CmsSlugGenerator = {
        generate: generateSlug,
        init: initSlugGenerators
    };

    document.addEventListener('DOMContentLoaded', initSlugGenerators);

})(window, document);
