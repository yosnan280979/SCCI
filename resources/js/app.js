import './bootstrap';
import axios from 'axios';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/* ============================================================
 * SCCI · Tema auto (claro/oscuro)
 * ============================================================ */
const ThemeManager = (() => {
    const KEY = 'scci-theme';
    const html = document.documentElement;

    function apply(mode) {
        html.setAttribute('data-theme', mode);
        html.classList.toggle('dark', mode === 'dark');
        const toggle = document.querySelector('.scci-theme-toggle');
        if (toggle) {
            toggle.setAttribute('aria-label', mode === 'dark' ? 'Activar modo claro' : 'Activar modo oscuro');
            toggle.setAttribute('title', mode === 'dark' ? 'Modo claro' : 'Modo oscuro');
        }
    }

    function currentSystem() {
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function init() {
        const saved = localStorage.getItem(KEY);
        apply(saved === 'dark' || saved === 'light' ? saved : currentSystem());

        // Escuchar cambios del navegador SOLO si el usuario no ha forzado un modo
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem(KEY)) {
                apply(e.matches ? 'dark' : 'light');
            }
        });

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.scci-theme-toggle');
            if (!btn) return;
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            localStorage.setItem(KEY, next);
            apply(next);
        });
    }

    return { init, apply };
})();

/* ============================================================
 * SCCI · Sidebar (submenús + estado activo)
 * ============================================================ */
const Sidebar = (() => {
    function init() {
        document.querySelectorAll('.scci-nav__item.has-submenu > .scci-nav__link')
            .forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const item = link.parentElement;
                    const wasOpen = item.classList.contains('open');
                    // Cierra los demás (opcional)
                    document.querySelectorAll('.scci-nav__item.has-submenu.open')
                        .forEach(i => { if (i !== item) i.classList.remove('open'); });
                    item.classList.toggle('open', !wasOpen);
                });
            });

        // Abrir automáticamente el submenú cuyo hijo está activo
        document.querySelectorAll('.scci-nav__item.has-submenu').forEach(item => {
            if (item.querySelector('.scci-nav__link.active')) {
                item.classList.add('open');
            }
        });
    }
    return { init };
})();

/* ============================================================
 * SCCI · Bootstrap tooltips (si están presentes)
 * ============================================================ */
function initBootstrapTooltips() {
    if (typeof bootstrap === 'undefined' || !bootstrap.Tooltip) return;
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
        .forEach(el => new bootstrap.Tooltip(el));
}

/* ============================================================
 * SCCI · Auto-init
 * ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
    ThemeManager.init();
    Sidebar.init();
    initBootstrapTooltips();
});

export { ThemeManager };