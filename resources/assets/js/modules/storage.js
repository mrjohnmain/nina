/*
 * What NINA's widgets keep in the visitor's browser. Local storage where it can be used, otherwise memory,
 * such as in some private windows, so that a widget still works until the page is left.
 */

/**
 * A place to keep one value
 * @param {Storage|null} storage Usually window.localStorage
 * @param {string} key Its key
 * @param {function} parse Turns what was kept back into a value, coping with anything
 * @param {string} empty What is kept when there is nothing yet
 */
// Changes saved by another widget on the same page, which the browser's storage event does not report
const thisPage = new EventTarget();

export function keep(storage, key, parse, empty = '[]') {
    let memory = empty;
    const self = {};

    return Object.assign(self, {
        key,
        /** Call back when another widget, in this tab or another, changes the same key */
        onChange(callback) {
            thisPage.addEventListener('saved', (event) => event.detail.key === key && event.detail.from !== self && callback());

            if(typeof window !== 'undefined') {
                window.addEventListener('storage', (event) => event.key === key && callback());
            }
        },
        load() {
            try {
                return parse(storage.getItem(key) ?? empty);
            }
            catch {
                return parse(memory);
            }
        },
        /** @return {boolean} Whether the browser kept it, rather than only this page */
        save(value) {
            let kept = true;

            memory = typeof value === 'string' ? value : JSON.stringify(value);

            try {
                storage.setItem(key, memory);
            }
            catch {
                // Kept in memory for this page instead, such as where storage is full or refused
                kept = false;
            }

            thisPage.dispatchEvent(new CustomEvent('saved', { detail: { key, from: self } }));

            return kept;
        },
    });
}

/**
 * JSON that must be a list, keeping only the items that pass a check
 */
export function parseList(json, valid) {
    try {
        const items = JSON.parse(json);

        return Array.isArray(items) ? items.filter((item) => item && valid(item)) : [];
    }
    catch {
        return [];
    }
}

/** Local storage, or null where reading it is refused */
export function localStorageOrNull() {
    try {
        return window.localStorage;
    }
    catch {
        return null;
    }
}

/** A short random ID */
export const newId = (now = Date.now()) => now.toString(36) + Math.random().toString(36).slice(2, 8);

/**
 * A start and pause button, which shows the icon and says the action for what pressing it would do
 * @param {HTMLElement} button Holding icons marked data-icon="start" and "stop"
 * @param {boolean} running Whether it is running
 * @param {object} labels With startLabel and stopLabel
 */
export function showToggle(button, running, labels) {
    const label = running ? labels.stopLabel : labels.startLabel;

    button.setAttribute('aria-label', label);
    button.setAttribute('aria-pressed', String(running));
    button.title = label;
    button.querySelector('[data-icon=start]').hidden = running;
    button.querySelector('[data-icon=stop]').hidden = !running;
}
