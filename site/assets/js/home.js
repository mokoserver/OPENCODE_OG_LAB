(() => {
    'use strict';

    /* ---------- Табы потока ---------- */

    const tablist = document.querySelector('[data-tabs]');
    if (!tablist) {
        return;
    }

    const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));
    const panels = Array.from(tablist.querySelectorAll('[data-panel]'));

    function activate(tab, focus = false) {
        const key = tab.getAttribute('data-tab');

        tabs.forEach((item) => {
            const active = item === tab;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-selected', active ? 'true' : 'false');
            item.tabIndex = active ? 0 : -1;
        });

        panels.forEach((panel) => {
            const active = panel.getAttribute('data-panel') === key;
            panel.classList.toggle('is-active', active);
            panel.hidden = !active;
        });

        if (focus) {
            tab.focus();
        }

        if (key && key !== 'news') {
            history.replaceState(null, '', `#feed-${key}`);
        } else {
            history.replaceState(null, '', '#feed');
        }
    }

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activate(tab));

        tab.addEventListener('keydown', (event) => {
            let next = null;

            if (event.key === 'ArrowRight') {
                next = tabs[(index + 1) % tabs.length];
            } else if (event.key === 'ArrowLeft') {
                next = tabs[(index - 1 + tabs.length) % tabs.length];
            } else if (event.key === 'Home') {
                next = tabs[0];
            } else if (event.key === 'End') {
                next = tabs[tabs.length - 1];
            }

            if (next) {
                event.preventDefault();
                activate(next, true);
            }
        });
    });

    const hashTab = tabs.find((tab) => location.hash === `#feed-${tab.getAttribute('data-tab')}`);
    if (hashTab && hashTab !== tabs[0]) {
        activate(hashTab);
    }

    /* ---------- Узлы платы ---------- */

    const board = document.getElementById('hero-board');
    const readout = board ? board.querySelector('[data-readout-line]') : null;
    const nodes = board ? Array.from(board.querySelectorAll('.board-node')) : [];

    nodes.forEach((node) => {
        const show = () => {
            nodes.forEach((item) => item.classList.remove('is-on'));
            node.classList.add('is-on');
            if (readout) {
                readout.textContent = node.getAttribute('data-readout') || '';
            }
        };

        node.addEventListener('click', show);
        node.addEventListener('mouseenter', show);
        node.addEventListener('focus', show);
    });
})();
