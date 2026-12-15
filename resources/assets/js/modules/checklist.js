/*
 * NINA's checklist widget: items to tick off, kept in the browser's local storage and in step across tabs.
 *
 * The functions before mount() change nothing they are given, so they can be tested alone.
 */

import { logUse } from './usage.js';
import { keep, localStorageOrNull, newId, parseList } from './storage.js';

const TEXT_LENGTH = 200;

export const storageKey = (reference) => 'nina.checklist.' + reference;

export const parse = (json) => parseList(json, (item) => typeof item.id === 'string' && typeof item.text === 'string' && typeof item.done === 'boolean');

export const store = (storage, reference) => keep(storage, storageKey(reference), parse);

export function add(items, text, id = newId()) {
    const tidied = String(text).trim().slice(0, TEXT_LENGTH);

    return tidied ? [...items, { id, text: tidied, done: false }] : items;
}

export const toggle = (items, id) => items.map((item) => item.id === id ? { ...item, done: !item.done } : item);

export const remove = (items, id) => items.filter((item) => item.id !== id);

export const clearDone = (items) => items.filter((item) => !item.done);

/** Moves an item up or down one place */
export function move(items, id, by) {
    const from = items.findIndex((item) => item.id === id);
    const to = from + by;

    if(from < 0 || to < 0 || to >= items.length) {
        return items;
    }

    const moved = [...items];

    [moved[from], moved[to]] = [moved[to], moved[from]];

    return moved;
}

export const progress = (items) => ({ done: items.filter((item) => item.done).length, total: items.length });

/**
 * Bring the checklist drawn by NINA's widget/checklist view to life
 */
export function mount(element, { storage = localStorageOrNull() } = {}) {
    if(element.ninaChecklist) {
        return element.ninaChecklist;
    }

    const kept = store(storage, element.dataset.ninaChecklist || 'default');
    const list = element.querySelector('[data-checklist-list]');
    const template = element.querySelector('[data-checklist-template]');
    const count = element.querySelector('[data-checklist-progress]');
    const clear = element.querySelector('[data-checklist-clear]');
    let items = kept.load();

    const update = (changed) => {
        items = changed;
        kept.save(items);
        draw();
    };

    function draw() {
        list.replaceChildren(...items.map((item, index) => {
            const row = template.content.firstElementChild.cloneNode(true);
            const box = row.querySelector('[data-checklist-done]');

            row.dataset.checklistId = item.id;
            row.classList.toggle('done', item.done);
            box.checked = item.done;
            box.id = element.id + '-' + item.id;
            row.querySelector('label').htmlFor = box.id;
            row.querySelector('[data-checklist-text]').textContent = item.text;
            row.querySelector('[data-checklist-action=up]').disabled = index === 0;
            row.querySelector('[data-checklist-action=down]').disabled = index === items.length - 1;

            return row;
        }));

        const { done, total } = progress(items);

        count.textContent = total ? element.dataset.progressLabel.replace(':done', done).replace(':total', total) : element.dataset.emptyLabel;
        element.querySelector('[data-checklist-bar]').style.width = (total ? Math.round(done / total * 100) : 0) + '%';
        clear.hidden = done === 0;
    }

    element.querySelector('[data-checklist-add]').addEventListener('submit', (event) => {
        event.preventDefault();

        const input = event.target.elements.text;

        if(input.value.trim()) {
            logUse(element, 'checklist', 'add', element.dataset.ninaChecklist);
        }

        update(add(items, input.value));
        input.value = '';
        input.focus();
    });

    list.addEventListener('change', (event) => {
        const id = event.target.closest('[data-checklist-id]')?.dataset.checklistId;

        if(id && event.target.matches('[data-checklist-done]')) {
            update(toggle(items, id));
        }
    });

    list.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-checklist-action]');
        const id = button?.closest('[data-checklist-id]')?.dataset.checklistId;

        if(id) {
            const action = button.dataset.checklistAction;

            update(action === 'remove' ? remove(items, id) : move(items, id, action === 'up' ? -1 : 1));
        }
    });

    clear.addEventListener('click', () => update(clearDone(items)));

    kept.onChange(() => {
        items = kept.load();
        draw();
    });

    element.querySelector('[data-checklist-needs-script]')?.remove();
    element.querySelector('[data-checklist-body]').hidden = false;
    draw();

    element.ninaChecklist = { get items() { return items; } };

    return element.ninaChecklist;
}

export function mountAll(root = document) {
    return [...(root.matches?.('[data-nina-checklist]') ? [root] : []), ...root.querySelectorAll('[data-nina-checklist]')].map((element) => mount(element));
}
