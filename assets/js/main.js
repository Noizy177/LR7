function showResult(panel, result) {
    const detail = panel.querySelector('[data-detail]');
    const value = panel.querySelector('[data-value]');
    const copy = panel.querySelector('[data-copy]');
    const error = Boolean(result.error);

    detail.textContent = result.detail ?? '';
    detail.hidden = !detail.textContent;
    value.textContent = result.error ?? result.value;
    panel.classList.toggle('result-error', error);
    panel.querySelector('.result-content').hidden = false;
    if (copy) {
        copy.textContent = 'Скопировать';
        copy.hidden = error || !navigator.clipboard;
    }
}

for (const form of document.querySelectorAll('[data-tool]')) {
    const panel = form.closest('.tool-card').querySelector('[data-result]');
    const copy = panel.querySelector('[data-copy]');

    if (copy && navigator.clipboard) {
        copy.hidden = panel.querySelector('.result-content').hidden || panel.classList.contains('result-error');
        copy.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(panel.querySelector('[data-value]').textContent);
                copy.textContent = 'Скопировано';
            } catch {
                copy.textContent = 'Не удалось скопировать';
            }
        });
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (form.hasAttribute('aria-busy')) return;

        const submitter = event.submitter;
        const data = new FormData(form, submitter);
        const url = new URL('api.php', location.href);
        const options = { method: form.method };
        if (form.method === 'get') {
            url.search = new URLSearchParams(data).toString();
        } else {
            options.body = data;
        }

        form.setAttribute('aria-busy', 'true');
        submitter?.setAttribute('aria-disabled', 'true');
        try {
            const response = await fetch(url, options);
            showResult(panel, await response.json());
        } catch {
            showResult(panel, { error: 'Не удалось получить ответ сервера. Попробуйте ещё раз.' });
        } finally {
            form.removeAttribute('aria-busy');
            submitter?.removeAttribute('aria-disabled');
        }
    });
}
