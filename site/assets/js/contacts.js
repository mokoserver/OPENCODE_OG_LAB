(() => {
    'use strict';

    const toast = document.querySelector('.bb-toast');
    let timer = 0;

    function showToast(text) {
        if (!toast) {
            return;
        }
        toast.textContent = text;
        toast.classList.add('is-visible');
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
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

    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.getAttribute('data-copy');
            if (!value) {
                return;
            }
            const ok = await copyText(value);
            showToast(ok ? 'Ссылка скопирована' : 'Не удалось скопировать');
        });
    });
})();
