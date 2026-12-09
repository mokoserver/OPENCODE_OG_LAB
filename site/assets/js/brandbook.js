(() => {
    'use strict';

    /* ---------- Тост ---------- */

    const toast = document.createElement('div');
    toast.className = 'bb-toast';
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-live', 'polite');
    document.body.appendChild(toast);

    let toastTimer = 0;

    function showToast(text) {
        toast.textContent = text;
        toast.classList.add('is-visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => {
            toast.classList.remove('is-visible');
        }, 1800);
    }

    async function copyText(text) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch (error) {
            const field = document.createElement('textarea');
            field.value = text;
            field.setAttribute('readonly', '');
            field.style.position = 'fixed';
            field.style.opacity = '0';
            document.body.appendChild(field);
            field.select();
            const ok = document.execCommand('copy');
            document.body.removeChild(field);
            return ok;
        }
    }

    document.querySelectorAll('[data-copy]').forEach((element) => {
        element.addEventListener('click', async () => {
            const value = element.getAttribute('data-copy');
            if (!value) {
                return;
            }
            const ok = await copyText(value);
            showToast(ok ? `Скопировано: ${value}` : 'Не удалось скопировать');
        });
    });

    document.querySelectorAll('[data-copy-from]').forEach((button) => {
        button.addEventListener('click', async () => {
            const selector = button.getAttribute('data-copy-from');
            const source = selector ? document.querySelector(selector) : null;
            if (!source) {
                return;
            }
            const ok = await copyText(source.textContent.trim());
            showToast(ok ? 'Токены скопированы' : 'Не удалось скопировать');
        });
    });

    /* ---------- Подсветка раздела ---------- */

    const links = Array.from(document.querySelectorAll('.bb-side-nav a'));
    if (links.length === 0) {
        return;
    }

    const bySection = new Map();
    links.forEach((link) => {
        const href = link.getAttribute('href') || '';
        if (!href.startsWith('#')) {
            return;
        }
        const section = document.getElementById(href.slice(1));
        if (section) {
            bySection.set(section, link);
        }
    });

    if (bySection.size === 0) {
        return;
    }

    if (!links.some((link) => link.classList.contains('is-current'))) {
        links[0].classList.add('is-current');
    }

    if (!('IntersectionObserver' in window)) {
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }
                const link = bySection.get(entry.target);
                if (!link) {
                    return;
                }
                links.forEach((item) => item.classList.remove('is-current'));
                link.classList.add('is-current');
            });
        },
        { rootMargin: '-15% 0px -75% 0px' }
    );

    bySection.forEach((link, section) => observer.observe(section));
})();
