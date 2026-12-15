/*
 * NINA's poll widget: votes without leaving the page, then shows the results the server sends back.
 * Without JavaScript the form posts as usual and the page comes back with the results.
 */

export async function vote(form, send = fetch) {
    const response = await send(form.action, {
        method: 'POST',
        body: new FormData(form),
        // Asking for JSON makes a refused vote come back as its reason, rather than a redirect to the page
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        credentials: 'same-origin',
    });

    if(response.ok && !response.redirected) {
        return { results: await response.text() };
    }

    const body = await response.json().catch(() => ({}));

    return { error: Object.values(body.errors ?? {}).flat()[0] ?? body.message ?? null };
}

export function mount(element) {
    if(element.ninaPoll) {
        return element.ninaPoll;
    }

    element.addEventListener('submit', async (event) => {
        const form = event.target.closest('[data-poll-form]');

        if(!form) {
            return;
        }

        event.preventDefault();

        const button = form.querySelector('[type=submit]');
        const error = form.querySelector('[data-poll-error]');

        button.disabled = true;

        const outcome = await vote(form).catch(() => ({ error: null }));

        if(outcome.results !== undefined) {
            // The server's own escaped view of the results, in place of the form
            (element.querySelector('[data-poll-body]') ?? element).innerHTML = outcome.results;
            return;
        }

        error.textContent = outcome.error ?? element.dataset.failedLabel ?? '';
        error.hidden = false;
        button.disabled = false;
    });

    element.ninaPoll = {};

    return element.ninaPoll;
}

export function mountAll(root = document) {
    return [...(root.matches?.('[data-nina-poll]') ? [root] : []), ...root.querySelectorAll('[data-nina-poll]')].map(mount);
}
