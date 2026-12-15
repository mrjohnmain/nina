/*
 * Tells the server a widget was used in the browser, such as a roll of the dice, which it would not hear of
 * otherwise. Only the widget, what was done and which one are sent; the server takes the page from the request.
 * A failure is ignored, as counting must never get in the way.
 */

/**
 * @param {HTMLElement} element The widget, whose title bar holds the address to report to
 * @param {string} widget Widget type, such as dice
 * @param {string} action One the server allows for that widget, such as roll
 * @param {string} [reference] Which one, such as a list's name
 */
export function logUse(element, widget, action, reference = '') {
    try {
        const token = document.querySelector('meta[name=csrf-token]')?.content;
        const address = element.querySelector('[data-usage-url]')?.dataset.usageUrl;

        if(!token || !address) {
            return;
        }

        fetch(address.replace(/WIDGET$/, widget), {
            method: 'POST',
            keepalive: true,
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ action, reference }),
        }).catch(() => {});
    }
    catch {
        // Never in the way
    }
}
