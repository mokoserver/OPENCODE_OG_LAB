(() => {
    'use strict';

    /* ---------- Узлы платы ---------- */

    const board = document.getElementById('hero-board');
    if (!board) {
        return;
    }

    const readout = board.querySelector('[data-readout-line]');
    const nodes = Array.from(board.querySelectorAll('.board-node'));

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
