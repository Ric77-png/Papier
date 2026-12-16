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

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm');
            if (!window.confirm(message)) {
                event.preventDefault();
                return;
            }

            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                if (form.hasAttribute('data-confirm-pending')) {
                    button.textContent = form.getAttribute('data-confirm-pending');
                }
            }
        });
    });

    document.querySelectorAll('button[data-confirm], a[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            const message = element.getAttribute('data-confirm');
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
