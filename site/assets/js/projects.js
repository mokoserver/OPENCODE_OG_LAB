(() => {
    'use strict';

    /* ---------- Витрина проектов ---------- */

    const showcase = document.querySelector('[data-showcase]');

    if (showcase) {
        const slides = Array.from(showcase.querySelectorAll('.pr-slide'));
        const indexButtons = Array.from(showcase.querySelectorAll('.pr-index-btn'));
        const counter = showcase.querySelector('[data-current]');
        const prevButton = showcase.querySelector('[data-prev]');
        const nextButton = showcase.querySelector('[data-next]');

        let current = 0;

        const pad = (value) => String(value).padStart(2, '0');

        const show = (index) => {
            if (slides.length === 0) {
                return;
            }

            current = (index + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                const active = i === current;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
                if (active) {
                    slide.removeAttribute('inert');
                } else {
                    slide.setAttribute('inert', '');
                }
            });

            indexButtons.forEach((button, i) => {
                button.classList.toggle('is-active', i === current);
            });

            if (counter) {
                counter.textContent = pad(current + 1);
            }
        };

        if (prevButton) {
            prevButton.addEventListener('click', () => show(current - 1));
        }

        if (nextButton) {
            nextButton.addEventListener('click', () => show(current + 1));
        }

        indexButtons.forEach((button, i) => {
            button.addEventListener('click', () => show(i));
        });

        showcase.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                show(current - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                show(current + 1);
            }
        });

        let touchStart = null;

        showcase.addEventListener('touchstart', (event) => {
            touchStart = event.touches[0] ? event.touches[0].clientX : null;
        }, { passive: true });

        showcase.addEventListener('touchend', (event) => {
            if (touchStart === null) {
                return;
            }

            const end = event.changedTouches[0] ? event.changedTouches[0].clientX : touchStart;
            const delta = end - touchStart;
            touchStart = null;

            if (Math.abs(delta) > 50) {
                show(current + (delta < 0 ? 1 : -1));
            }
        }, { passive: true });

        show(0);
    }

    /* ---------- Фильтр работ ---------- */

    const filterButtons = Array.from(document.querySelectorAll('.pr-filter'));
    const cards = Array.from(document.querySelectorAll('.pr-card'));
    const emptyState = document.querySelector('.pr-empty');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.getAttribute('data-filter') || 'all';

            filterButtons.forEach((item) => {
                item.classList.toggle('is-active', item === button);
            });

            let visible = 0;

            cards.forEach((card) => {
                const match = filter === 'all' || card.getAttribute('data-category') === filter;
                card.hidden = !match;
                if (match) {
                    visible++;
                }
            });

            if (emptyState) {
                emptyState.hidden = visible !== 0;
            }
        });
    });

    /* ---------- Обложки ---------- */

    document.querySelectorAll('.pr-card-media img').forEach((img) => {
        img.addEventListener(
            'error',
            () => {
                const media = img.closest('.pr-card-media');
                if (media) {
                    media.classList.add('is-broken');
                }
            },
            { once: true }
        );
    });
})();
