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

    const appShell = document.querySelector('.app-shell');
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    const desktopSidebar = window.matchMedia('(min-width: 721px)');
    const sidebarPreferenceKey = 'sole-space-sidebar-collapsed';
    if (appShell && sidebarToggle) {
        if (desktopSidebar.matches && localStorage.getItem(sidebarPreferenceKey) === 'true') {
            appShell.classList.add('sidebar-collapsed');
        }

        const syncSidebarButton = () => {
            const isOpen = desktopSidebar.matches
                ? !appShell.classList.contains('sidebar-collapsed')
                : appShell.classList.contains('sidebar-open-mobile');
            sidebarToggle.setAttribute('aria-expanded', String(isOpen));
            sidebarToggle.setAttribute('aria-label', isOpen ? 'Sembunyikan menu' : 'Tampilkan menu');
        };

        sidebarToggle.addEventListener('click', () => {
            if (desktopSidebar.matches) {
                appShell.classList.toggle('sidebar-collapsed');
                localStorage.setItem(sidebarPreferenceKey, String(appShell.classList.contains('sidebar-collapsed')));
            } else {
                appShell.classList.toggle('sidebar-open-mobile');
            }
            syncSidebarButton();
        });

        desktopSidebar.addEventListener('change', () => {
            appShell.classList.remove('sidebar-open-mobile', 'sidebar-collapsed');
            if (desktopSidebar.matches && localStorage.getItem(sidebarPreferenceKey) === 'true') {
                appShell.classList.add('sidebar-collapsed');
            }
            syncSidebarButton();
        });
        syncSidebarButton();

        document.addEventListener('click', (event) => {
            if (!desktopSidebar.matches
                && appShell.classList.contains('sidebar-open-mobile')
                && !event.target.closest('#primary-sidebar, [data-sidebar-toggle]')) {
                appShell.classList.remove('sidebar-open-mobile');
                syncSidebarButton();
            }
        });
    }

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
