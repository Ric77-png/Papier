document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-list-search]').forEach((form) => {
        let timer;

        form.querySelectorAll('[data-search-debounce]').forEach((input) => {
            input.addEventListener('input', () => {
                window.clearTimeout(timer);
                timer = window.setTimeout(() => form.requestSubmit(), 400);
            });
        });

        form.querySelectorAll('[data-submit-change]').forEach((input) => {
            input.addEventListener('change', () => form.requestSubmit());
        });
    });
});
