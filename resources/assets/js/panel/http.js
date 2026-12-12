/** For what is not a page, such as uploads and the search, whose controllers answer with JSON */
export async function http(url, { method = 'GET', body, signal } = {}) {
    const token = document.cookie.split('; ').find((cookie) => cookie.startsWith('XSRF-TOKEN='))?.slice('XSRF-TOKEN='.length);
    const isForm = body instanceof FormData;

    const response = await fetch(url, {
        method,
        signal,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(token ? { 'X-XSRF-TOKEN': decodeURIComponent(token) } : {}),
            ...(body && !isForm ? { 'Content-Type': 'application/json' } : {}),
        },
        body: body && !isForm ? JSON.stringify(body) : body,
    });

    const answer = await response.json().catch(() => ({}));

    if (!response.ok || answer.success === false) {
        throw new Error(response.status === 413 ? 'That file is too large.' : answer.message || 'Something went wrong. Please try again.');
    }

    return answer;
}
