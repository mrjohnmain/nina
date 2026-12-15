/*
 * NINA's notes widget: notes to create, edit and delete, kept in the browser's local storage as they are typed,
 * and in step with the same notes in other widgets and tabs.
 *
 * The functions before mount() change nothing they are given, so they can be tested alone.
 */

import { logUse } from './usage.js';
import { keep, localStorageOrNull, newId } from './storage.js';

export const MOST = 20000;
export const MOST_NOTES = 200;
const TITLE_LENGTH = 120;
const PAUSE = 400;

export const storageKey = (reference) => 'nina.notes.' + reference;

const valid = (note) => note && typeof note.id === 'string' && typeof note.title === 'string' && typeof note.text === 'string' && Number.isFinite(note.updatedAt);

/**
 * The notes kept, coping with anything. The first version kept one notepad as plain text, which becomes a note.
 */
export function parse(raw) {
    try {
        const notes = JSON.parse(raw);

        const kept = Array.isArray(notes) ? notes.filter(valid) : [];

        // A list with nothing in it that is a note was the first version's text, such as "[1, 2, 3]"
        if(Array.isArray(notes) && (kept.length || !notes.length)) {
            return kept.map((note) => ({ ...note, title: note.title.slice(0, TITLE_LENGTH), text: note.text.slice(0, MOST) }));
        }
    }
    catch {
        // Plain text, from the first version
    }

    return typeof raw === 'string' && raw.trim() && raw !== '[]' ? [{ id: 'notepad', title: '', text: raw.slice(0, MOST), updatedAt: 0 }] : [];
}

export const store = (storage, reference) => keep(storage, storageKey(reference), parse);

/** A new, empty note, first in the list */
export const add = (notes, now, id = newId(now)) => notes.length >= MOST_NOTES ? notes : [{ id, title: '', text: '', updatedAt: now }, ...notes];

export const edit = (notes, id, changes, now) => notes.map((note) => note.id === id ? {
    ...note,
    title: String(changes.title ?? note.title).slice(0, TITLE_LENGTH),
    text: String(changes.text ?? note.text).slice(0, MOST),
    updatedAt: now,
} : note);

export const remove = (notes, id) => notes.filter((note) => note.id !== id);

/** The most recently changed first */
export const newestFirst = (notes) => [...notes].sort((a, b) => b.updatedAt - a.updatedAt);

/** Its title, or else its first line, or nothing */
export const titleOf = (note) => note.title.trim() || note.text.trim().split('\n')[0].slice(0, TITLE_LENGTH);

/**
 * Bring the notes drawn by NINA's widget/notes view to life
 */
export function mount(element, { storage = localStorageOrNull(), clock = Date.now, confirm = (message) => window.confirm(message) } = {}) {
    if(element.ninaNotes) {
        return element.ninaNotes;
    }

    const kept = store(storage, element.dataset.ninaNotes || 'default');
    const list = element.querySelector('[data-notes-list]');
    const editor = element.querySelector('[data-notes-editor]');
    const title = element.querySelector('[data-notes-title]');
    const text = element.querySelector('[data-notes-text]');
    const status = element.querySelector('[data-notes-status]');
    const dates = new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' });
    let notes = kept.load();
    let open = newestFirst(notes)[0]?.id ?? null;
    let waiting = null;

    const current = () => notes.find((note) => note.id === open);

    // The note being typed in, which another tab or widget may delete before it is saved
    let editing = null;

    function save() {
        const id = editing ?? open;

        clearTimeout(waiting);
        waiting = null;
        editing = null;

        // Deleted elsewhere while being typed in, so it comes back rather than the typing going into another note
        if(!notes.some((note) => note.id === id)) {
            notes = [{ id, title: '', text: '', updatedAt: clock() }, ...notes];
        }

        notes = edit(notes, id, { title: title.value, text: text.value }, clock());
        status.textContent = kept.save(notes) ? element.dataset.savedLabel : element.dataset.notSavedLabel;
        drawList();
    }

    function drawList() {
        list.replaceChildren(...newestFirst(notes).map((note) => {
            const item = document.createElement('li');
            const button = document.createElement('button');
            const name = document.createElement('span');
            const when = document.createElement('span');

            button.type = 'button';
            button.className = 'nina-notes-item' + (note.id === open ? ' active' : '');
            button.dataset.noteId = note.id;
            button.setAttribute('aria-current', String(note.id === open));
            name.className = 'd-block text-truncate fw-bold';
            name.textContent = titleOf(note) || element.dataset.untitledLabel;
            when.className = 'nina-notes-when';
            when.textContent = note.updatedAt ? dates.format(note.updatedAt) : '';
            button.append(name, when);
            item.append(button);

            return item;
        }));

        element.querySelector('[data-notes-empty]').hidden = notes.length > 0;
    }

    function drawEditor() {
        const note = current();

        editor.hidden = !note;
        title.value = note?.title ?? '';
        text.value = note?.text ?? '';
        status.textContent = '';
        element.querySelector('[data-notes-length]').textContent = text.value.length + ' / ' + MOST;
    }

    function choose(id) {
        if(waiting) {
            save();
        }

        open = id;
        drawList();
        drawEditor();
    }

    element.querySelector('[data-notes-new]').addEventListener('click', () => {
        if(waiting) {
            save();
        }

        notes = add(notes, clock());
        logUse(element, 'notes', 'add', element.dataset.ninaNotes);
        kept.save(notes);
        choose(newestFirst(notes)[0].id);
        title.focus();
    });

    list.addEventListener('click', (event) => {
        const id = event.target.closest('[data-note-id]')?.dataset.noteId;

        if(id) {
            choose(id);
        }
    });

    // Saved once typing pauses, and straight away when leaving
    [title, text].forEach((field) => {
        field.addEventListener('input', () => {
            editing = open;
            status.textContent = '';
            element.querySelector('[data-notes-length]').textContent = text.value.length + ' / ' + MOST;
            clearTimeout(waiting);
            waiting = setTimeout(save, PAUSE);
        });
        field.addEventListener('blur', () => waiting && save());
    });
    window.addEventListener('pagehide', () => waiting && save());

    element.querySelector('[data-notes-delete]').addEventListener('click', () => {
        if(current() && confirm(element.dataset.deleteConfirm.replace(':title', titleOf(current()) || element.dataset.untitledLabel))) {
            clearTimeout(waiting);
            waiting = null;
            editing = null;
            notes = remove(notes, open);
            kept.save(notes);
            open = newestFirst(notes)[0]?.id ?? null;
            drawList();
            drawEditor();
        }
    });

    kept.onChange(() => {
        notes = kept.load();
        // The note being typed in stays open even if it was deleted elsewhere, as saving brings it back
        open = current() || waiting ? open : newestFirst(notes)[0]?.id ?? null;
        drawList();

        // Someone typing here keeps what they are typing
        if(![title, text].includes(document.activeElement)) {
            drawEditor();
        }
    });

    text.maxLength = MOST;
    title.maxLength = TITLE_LENGTH;
    element.querySelector('[data-notes-needs-script]')?.remove();
    element.querySelector('[data-notes-body]').hidden = false;
    drawList();
    drawEditor();

    element.ninaNotes = { get notes() { return notes; }, save };

    return element.ninaNotes;
}

export function mountAll(root = document) {
    return [...(root.matches?.('[data-nina-notes]') ? [root] : []), ...root.querySelectorAll('[data-nina-notes]')].map((element) => mount(element));
}
