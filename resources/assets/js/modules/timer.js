/*
 * NINA's timer widget: named timers that can be started and stopped, kept in the browser's
 * local storage. A running timer stores when it started rather than ticking, so it keeps
 * counting while the visitor is on other pages or has closed the browser.
 *
 * The functions before mount() change nothing they are given, so they can be tested alone.
 */

import { logUse } from './usage.js';
import { keep, localStorageOrNull, newId, parseList, showToggle } from './storage.js';

const SECOND = 1000;
const MINUTE = 60 * SECOND;
const HOUR = 60 * MINUTE;
const NAME_LENGTH = 80;

export const storageKey = (reference) => 'nina.timer.' + reference;

/**
 * How long a timer has run, in milliseconds
 */
export function elapsed(timer, now) {
    return timer.elapsed + (timer.startedAt === null ? 0 : Math.max(0, now - timer.startedAt));
}

/**
 * Milliseconds as hours, minutes and seconds, such as 1:02:03
 */
export function format(milliseconds) {
    const hours = Math.floor(milliseconds / HOUR);
    const minutes = Math.floor((milliseconds % HOUR) / MINUTE);
    const seconds = Math.floor((milliseconds % MINUTE) / SECOND);

    return hours + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
}

export function total(timers, now) {
    return timers.reduce((sum, timer) => sum + elapsed(timer, now), 0);
}

/**
 * A new timer, already running
 */
export function add(timers, name, now, id = newId(now)) {
    return [...timers, { id, name: String(name).trim().slice(0, NAME_LENGTH), elapsed: 0, startedAt: now }];
}

const change = (timers, id, changed) => timers.map((timer) => timer.id === id ? { ...timer, ...changed(timer) } : timer);

export function start(timers, id, now) {
    return change(timers, id, (timer) => timer.startedAt === null ? { startedAt: now } : {});
}

export function stop(timers, id, now) {
    return change(timers, id, (timer) => ({ elapsed: elapsed(timer, now), startedAt: null }));
}

export function toggle(timers, id, now) {
    const timer = timers.find((timer) => timer.id === id);

    return timer?.startedAt === null ? start(timers, id, now) : stop(timers, id, now);
}

export function reset(timers, id, now) {
    return change(timers, id, (timer) => ({ elapsed: 0, startedAt: timer.startedAt === null ? null : now }));
}

export function remove(timers, id) {
    return timers.filter((timer) => timer.id !== id);
}

/**
 * Only well-formed timers, so that a damaged or edited store cannot break the page
 */
export const parse = (json) => parseList(json, (timer) =>
    typeof timer.id === 'string' && typeof timer.name === 'string'
    && Number.isFinite(timer.elapsed) && timer.elapsed >= 0
    && (timer.startedAt === null || Number.isFinite(timer.startedAt))
);

export const store = (storage, reference) => keep(storage, storageKey(reference), parse);

/**
 * Bring the timer widget drawn by NINA's widget/timer view to life
 */
export function mount(element, { storage = localStorageOrNull(), clock = Date.now } = {}) {
    if(element.ninaTimer) {
        return element.ninaTimer;
    }

    const timers = store(storage, element.dataset.ninaTimer || 'default');
    const list = element.querySelector('[data-timer-list]');
    const template = element.querySelector('[data-timer-template]');
    const empty = element.querySelector('[data-timer-empty]');
    const totalTime = element.querySelector('[data-timer-total]');
    let state = timers.load();

    const update = (changed) => {
        state = changed;
        timers.save(state);
        draw();
    };

    // Rows are built from a template with textContent, so a timer's name is never read as HTML
    function draw() {
        list.replaceChildren(...state.map((timer) => {
            const row = template.content.firstElementChild.cloneNode(true);

            row.dataset.timerId = timer.id;
            row.classList.toggle('running', timer.startedAt !== null);
            row.querySelector('[data-timer-name]').textContent = timer.name;
            showToggle(row.querySelector('[data-timer-toggle]'), timer.startedAt !== null, element.dataset);

            return row;
        }));

        empty.hidden = state.length > 0;
        tick();
    }

    function tick() {
        const now = clock();

        list.querySelectorAll('[data-timer-id]').forEach((row) => {
            const timer = state.find((timer) => timer.id === row.dataset.timerId);

            row.querySelector('[data-timer-time]').textContent = format(elapsed(timer, now));
        });

        totalTime.textContent = format(total(state, now));
    }

    element.querySelector('[data-timer-add]').addEventListener('submit', (event) => {
        event.preventDefault();

        const input = event.target.elements.name;

        if(input.value.trim()) {
            logUse(element, 'timer', 'add', element.dataset.ninaTimer);
            update(add(state, input.value, clock()));
            input.value = '';
        }
    });

    list.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-timer-action]');
        const id = button?.closest('[data-timer-id]')?.dataset.timerId;

        if(!id) {
            return;
        }

        const actions = { toggle, reset, remove };

        update(actions[button.dataset.timerAction](state, id, clock()));
    });

    // Another timer widget, here or in another tab, changed the same timers
    timers.onChange(() => {
        state = timers.load();
        draw();
    });

    // Several times a second, so the second shown is never more than a moment behind
    const interval = setInterval(() => state.some((timer) => timer.startedAt !== null) && tick(), SECOND / 4);

    element.ninaTimer = { get timers() { return state; }, stop: () => clearInterval(interval) };
    element.querySelector('[data-timer-needs-script]')?.remove();
    element.querySelector('[data-timer-body]').hidden = false;

    draw();

    return element.ninaTimer;
}

/**
 * Start every timer widget inside an element
 */
export function mountAll(root = document) {
    return [...(root.matches?.('[data-nina-timer]') ? [root] : []), ...root.querySelectorAll('[data-nina-timer]')].map((element) => mount(element));
}
