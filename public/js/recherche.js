const input = document.querySelector('#search');
const results = document.querySelector('#search-results');
const status = document.querySelector('#search-status');
const eloMin = document.querySelector('#elo-min');
const eloMax = document.querySelector('#elo-max');

if (input && results && status && eloMin && eloMax) {
    let timer;
    let controller;

    const search = () => {
        clearTimeout(timer);
        controller?.abort();
        results.replaceChildren();

        const term = input.value.trim();
        if (term.length < 2) {
            status.textContent = '';
            return;
        }

        if (term.length > 50 || !eloMin.validity.valid || !eloMax.validity.valid ||
            (eloMin.value !== '' && eloMax.value !== '' && Number(eloMax.value) < Number(eloMin.value))) {
            status.textContent = input.dataset.invalid;
            return;
        }

        status.textContent = input.dataset.searching;
        timer = setTimeout(async () => {
            controller = new AbortController();

            try {
                const url = new URL(input.dataset.searchUrl, window.location.origin);
                url.searchParams.set('q', term);
                if (eloMin.value !== '') url.searchParams.set('elo_min', eloMin.value);
                if (eloMax.value !== '') url.searchParams.set('elo_max', eloMax.value);

                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                if (!response.ok) throw new Error('Search unavailable');

                const payload = await response.json();
                status.textContent = payload.data.length
                    ? input.dataset.count.replace(':count', payload.data.length)
                    : input.dataset.empty;

                for (const item of payload.data) {
                    const link = document.createElement('a');
                    link.href = item.url;
                    link.textContent = item.label;

                    const row = document.createElement('li');
                    row.append(link);
                    results.append(row);
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    status.textContent = input.dataset.error;
                }
            }
        }, 250);
    };

    for (const field of [input, eloMin, eloMax]) {
        field.addEventListener('input', search);
    }
}
