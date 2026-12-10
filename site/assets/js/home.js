(() => {
    'use strict';

    /* ---------- Переключатель ленты: Видео / Блог ---------- */

    const switchers = Array.from(document.querySelectorAll('[data-feed-switch]'));
    const panels = Array.from(document.querySelectorAll('[data-feed-panel]'));
    const feed = document.getElementById('feed');

    if (switchers.length === 0 || panels.length === 0) {
        return;
    }

    function activate(mode, scroll = false) {
        switchers.forEach((button) => {
            const active = button.getAttribute('data-feed-switch') === mode;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        panels.forEach((panel) => {
            const active = panel.getAttribute('data-feed-panel') === mode;
            panel.classList.toggle('is-active', active);
            panel.hidden = !active;
        });

        if (scroll && feed) {
            feed.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        history.replaceState(null, '', mode === 'blog' ? '#feed-blog' : '#feed-video');
    }

    switchers.forEach((button) => {
        button.addEventListener('click', () => {
            const mode = button.getAttribute('data-feed-switch');
            if (mode) {
                activate(mode, true);
            }
        });
    });

    if (location.hash === '#feed-blog') {
        activate('blog', false);
    }
})();
