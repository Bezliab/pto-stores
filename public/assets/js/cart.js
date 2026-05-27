(function () {
    'use strict';

    // ── Cart badge ──────────────────────────────────────────────────────────
    function updateCartBadge() {
        fetch('/cart/count', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.ok ? r.json() : null)
            .then(data => {
                if (!data) return;
                const badge = document.getElementById('cartBadge');
                if (badge) {
                    badge.textContent = data.count || 0;
                    badge.style.display = data.count > 0 ? 'flex' : 'none';
                }
            })
            .catch(() => {});
    }

    // ── Mobile nav toggle ───────────────────────────────────────────────────
    const toggle = document.getElementById('navbarToggle');
    const nav    = document.getElementById('navbarNav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            nav.classList.toggle('open');
            const spans = toggle.querySelectorAll('span');
            if (nav.classList.contains('open')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity   = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
            } else {
                spans.forEach(s => { s.style.transform = ''; s.style.opacity = ''; });
            }
        });
    }

    // ── Flash message auto-dismiss ──────────────────────────────────────────
    document.querySelectorAll('.alert').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.4s ease';
            el.style.opacity    = '0';
            setTimeout(() => el.remove(), 400);
        }, 5000);
    });

    // ── Admin sidebar mobile toggle ─────────────────────────────────────────
    const adminToggle  = document.getElementById('adminMenuToggle');
    const adminSidebar = document.getElementById('adminSidebar');
    if (adminToggle && adminSidebar) {
        adminToggle.addEventListener('click', () => adminSidebar.classList.toggle('open'));
    }

    // ── On load ─────────────────────────────────────────────────────────────
    updateCartBadge();
})();
