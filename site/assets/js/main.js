(() => {
    'use strict';

    // Подсветка пункта меню при прокрутке к якорным секциям.
    const navLinks = Array.from(document.querySelectorAll('.nav-link'));
    const targets = navLinks
        .map((link) => {
            const href = link.getAttribute('href') || '';
            if (!href.startsWith('/#')) {
                return null;
            }
            const element = document.getElementById(href.slice(2));
            return element ? { link, element } : null;
        })
        .filter(Boolean);

    if ('IntersectionObserver' in window && targets.length > 0) {
        const homeLink = navLinks.find((link) => link.getAttribute('href') === '/');

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    const match = targets.find((item) => item.element === entry.target);
                    if (!match) {
                        return;
                    }

                    if (entry.isIntersecting) {
                        navLinks.forEach((link) => link.classList.remove('is-active'));
                        match.link.classList.add('is-active');
                        return;
                    }

                    // Секция ушла из виду — возвращаем подсветку «Главной».
                    if (match.link.classList.contains('is-active')) {
                        match.link.classList.remove('is-active');
                        if (homeLink) {
                            homeLink.classList.add('is-active');
                        }
                    }
                });
            },
            { rootMargin: '-45% 0px -50% 0px' }
        );

        targets.forEach((item) => observer.observe(item.element));
    }

    // Если превью не загрузилось — не показываем битую картинку.
    document.querySelectorAll('.post-media img, .video-media img, .tg-gallery-item img').forEach((img) => {
        img.addEventListener(
            'error',
            () => {
                const media = img.closest('.post-media, .video-media, .tg-gallery-item');
                if (media) {
                    media.classList.add('is-broken');
                }
            },
            { once: true }
        );
    });
})();
