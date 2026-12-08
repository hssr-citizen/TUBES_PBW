(() => {
    'use strict';

    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-confirm]');
        if (form && !window.confirm(form.dataset.confirm || 'Lanjutkan tindakan ini?')) {
            event.preventDefault();
        }
    });

    document.addEventListener('change', (event) => {
        const select = event.target.closest('[data-submit-on-change]');
        if (select) select.form?.requestSubmit();

        if (event.target.matches('#report-period')) {
            const custom = event.target.value === 'custom';
            const form = event.target.form;
            form?.classList.toggle('is-custom', custom);
            form?.querySelectorAll('[data-custom-date]').forEach((input) => {
                input.required = custom;
                input.disabled = !custom;
            });
        }
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-print-page]')) window.print();
    });

    const period = document.querySelector('#report-period');
    if (period) {
        const custom = period.value === 'custom';
        period.form?.classList.toggle('is-custom', custom);
        period.form?.querySelectorAll('[data-custom-date]').forEach((input) => {
            input.required = custom;
            input.disabled = !custom;
        });
    }
})();
