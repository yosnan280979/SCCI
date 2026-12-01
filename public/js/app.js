(function () {
    'use strict';

    /* 1. TEMA (CLARO/OSCURO) */
    var ThemeManager = {
        KEY: 'scci-theme',
        apply: function (mode) {
            document.documentElement.setAttribute('data-theme', mode);
            document.documentElement.setAttribute('data-bs-theme', mode);
            document.querySelectorAll('.scci-theme-toggle').forEach(function (t) {
                t.setAttribute('title', mode === 'dark' ? 'Modo Claro' : 'Modo Oscuro');
            });
        },
        init: function () {
            var saved = localStorage.getItem(this.KEY);
            var sysDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            var mode = (saved === 'dark' || saved === 'light') ? saved : (sysDark ? 'dark' : 'light');
            this.apply(mode);

            document.addEventListener('click', function (e) {
                var btn = e.target.closest('.scci-theme-toggle');
                if (!btn) return;
                var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                localStorage.setItem(ThemeManager.KEY, next);
                ThemeManager.apply(next);
            });
        }
    };

    /* 2. SIDEBAR (ACORDEÓN) */
    var Sidebar = {
        init: function () {
            document.querySelectorAll('.scci-nav__item.has-submenu > .scci-nav__link').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    var item = link.parentElement;
                    var wasOpen = item.classList.contains('open');
                    document.querySelectorAll('.scci-nav__item.has-submenu.open').forEach(function (i) {
                        if (i !== item) i.classList.remove('open');
                    });
                    item.classList.toggle('open', !wasOpen);
                });
            });
            // Abrir automáticamente el menú si contiene la ruta activa
            document.querySelectorAll('.scci-nav__item.has-submenu').forEach(function (item) {
                if (item.querySelector('.scci-nav__link.active')) item.classList.add('open');
            });
        }
    };

    /* 3. ARREGLAR VISTA EN BLANCO (Efecto Reveal) */
    function initReveal() {
        var elements = document.querySelectorAll('.scci-reveal');
        if (!elements.length) return;
        
        if (!('IntersectionObserver' in window)) {
            // Fallback si el navegador es viejo
            elements.forEach(function (el) { el.classList.add('visible'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        elements.forEach(function (el) { observer.observe(el); });
        
        // Failsafe: Si por alguna razón el observer falla, mostrar todo a los 500ms
        setTimeout(function() {
            elements.forEach(function (el) { el.classList.add('visible'); });
        }, 500);
    }

    /* 4. CONTADORES KPI */
    function initCounters() {
        var elements = document.querySelectorAll('[data-counter]');
        if (!elements.length) return;
        
        elements.forEach(function(el) {
            var target = parseFloat(el.getAttribute('data-counter')) || 0;
            var duration = 1000;
            var startTime = null;
            
            function step(timestamp) {
                if (!startTime) startTime = timestamp;
                var progress = Math.min((timestamp - startTime) / duration, 1);
                var ease = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(target * ease);
                if (progress < 1) requestAnimationFrame(step);
                else el.textContent = target;
            }
            requestAnimationFrame(step);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        ThemeManager.init();
        Sidebar.init();
        initReveal();
        initCounters();
    });
})();