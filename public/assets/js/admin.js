(function () {
    'use strict';

    // ── Confirm delete dialogs ──────────────────────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', e => {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });

    // ── Table row click to navigate ─────────────────────────────────────────
    document.querySelectorAll('tr[data-href]').forEach(row => {
        row.style.cursor = 'pointer';
        row.addEventListener('click', () => window.location = row.dataset.href);
    });

    // ── Admin sidebar highlight current page ────────────────────────────────
    const links = document.querySelectorAll('.admin-nav-item');
    links.forEach(link => {
        if (link.href && window.location.pathname.startsWith(new URL(link.href).pathname)) {
            link.classList.add('active');
        }
    });
})();
