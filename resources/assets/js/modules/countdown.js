/*
 * NINA's countdown widget: the days, hours, minutes and seconds until a moment the server gives it, or the
 * visitor's own countdowns, kept in their browser. Each of theirs runs for a length of time, which can be started,
 * paused and reset like a kitchen timer, until a moment, or up from zero, like a work timer. A running one stores
 * when it ends or started rather than ticking, so it keeps counting while they are away.
 *
 * The functions before the mount functions change nothing they are given, so they can be tested alone.
 */

import { logUse } from './usage.js';
import { keep, localStorageOrNull, newId, parseList, showToggle } from './storage.js';

const SECOND = 1000;
const MINUTE = 60 * SECOND;
const HOUR = 60 * MINUTE;
const DAY = 24 * HOUR;

/**
 * What is left until a time, never below nothing
 * @return {object} days, hours, minutes and seconds, and whether it has come
 */
export function remaining(target, now) {
    const left = Math.max(0, target - now);

    return {
        days: Math.floor(left / DAY),
        hours: Math.floor((left % DAY) / HOUR),
        minutes: Math.floor((left % HOUR) / MINUTE),
        seconds: Math.floor((left % MINUTE) / SECOND),
        done: left === 0,
    };
}

export const pad = (number) => String(number).padStart(2, '0');

/**
 * Bring a countdown drawn by NINA's widget/countdown view to life
 */
export function mount(element, { clock = Date.now } = {}) {
    if(element.ninaCountdown) {
        return element.ninaCountdown;
    }

    const target = Date.parse(element.dataset.ninaCountdown);
    const parts = Object.fromEntries([...element.querySelectorAll('[data-countdown-part]')].map((part) => [part.dataset.countdownPart, part]));

    function tick() {
        const left = remaining(target, clock());

        parts.days.textContent = left.days;
        ['hours', 'minutes', 'seconds'].forEach((unit) => { parts[unit].textContent = pad(left[unit]); });

        if(left.done) {
            clearInterval(interval);
            element.classList.add('done');
            element.querySelector('[data-countdown-done]').hidden = false;
        }
    }

    const interval = setInterval(tick, SECOND / 4);

    tick();

    element.ninaCountdown = { stop: () => clearInterval(interval) };

    return element.ninaCountdown;
}

// The visitor's own countdowns

const NAME_LENGTH = 80;

export const storageKey = (list) => 'nina.countdown.' + list;

const KINDS = {
    until: (countdown) => Number.isFinite(countdown.target),
    duration: (countdown) => Number.isFinite(countdown.duration) && countdown.duration > 0
        && Number.isFinite(countdown.remaining) && countdown.remaining >= 0
        && (countdown.endsAt === null || Number.isFinite(countdown.endsAt)),
    up: (countdown) => Number.isFinite(countdown.elapsed) && countdown.elapsed >= 0
        && (countdown.startedAt === null || Number.isFinite(countdown.startedAt)),
};

export const parse = (json) => parseList(json, (countdown) =>
    typeof countdown.id === 'string' && typeof countdown.name === 'string' && Boolean(KINDS[countdown.kind]?.(countdown))
);

export const store = (storage, list) => keep(storage, storageKey(list), parse);

/** Hours, minutes and seconds as milliseconds, ignoring anything that is not a number */
export const durationOf = (hours, minutes, seconds) =>
    ((Math.max(0, Number(hours) || 0) * 60 + Math.max(0, Number(minutes) || 0)) * 60 + Math.max(0, Number(seconds) || 0)) * SECOND;

const named = (name) => String(name).trim().slice(0, NAME_LENGTH);

/** A countdown for a length of time, waiting to be started */
export const addDuration = (countdowns, name, duration, id = newId()) =>
    [...countdowns, { id, name: named(name), kind: 'duration', duration, remaining: duration, endsAt: null }];

/** A countdown to a moment, which is always running */
export const addUntil = (countdowns, name, target, id = newId()) =>
    [...countdowns, { id, name: named(name), kind: 'until', target }];

/** One that counts up from zero, waiting to be started, such as a work timer */
export const addUp = (countdowns, name, id = newId()) =>
    [...countdowns, { id, name: named(name), kind: 'up', elapsed: 0, startedAt: null }];

/** What is left, in milliseconds, or for one counting up, how long it has run */
export function left(countdown, now) {
    if(countdown.kind === 'until') {
        return Math.max(0, countdown.target - now);
    }

    if(countdown.kind === 'up') {
        return countdown.elapsed + (countdown.startedAt === null ? 0 : Math.max(0, now - countdown.startedAt));
    }

    return countdown.endsAt === null ? countdown.remaining : Math.max(0, countdown.endsAt - now);
}

/** Whether it has reached zero, which one counting up never does */
export const isFinished = (countdown, now) => countdown.kind !== 'up' && left(countdown, now) === 0;

export const isRunning = (countdown) => countdown.kind === 'until' || (countdown.kind === 'up' ? countdown.startedAt !== null : countdown.endsAt !== null);

// Only those for a length of time, or counting up, can be started, paused and reset
const change = (countdowns, id, changed) => countdowns.map((countdown) => countdown.id === id && countdown.kind !== 'until' ? { ...countdown, ...changed(countdown) } : countdown);

export const start = (countdowns, id, now) => change(countdowns, id, (countdown) => {
    if(countdown.kind === 'up') {
        return countdown.startedAt === null ? { startedAt: now } : {};
    }

    return countdown.endsAt === null && countdown.remaining > 0 ? { endsAt: now + countdown.remaining } : {};
});

export const stop = (countdowns, id, now) => change(countdowns, id, (countdown) => {
    if(countdown.kind === 'up') {
        return countdown.startedAt === null ? {} : { elapsed: left(countdown, now), startedAt: null };
    }

    return countdown.endsAt === null ? {} : { remaining: left(countdown, now), endsAt: null };
});

export const toggle = (countdowns, id, now) => {
    const countdown = countdowns.find((countdown) => countdown.id === id);

    return countdown && isRunning(countdown) ? stop(countdowns, id, now) : start(countdowns, id, now);
};

export const reset = (countdowns, id) => change(countdowns, id, (countdown) =>
    countdown.kind === 'up' ? { elapsed: 0, startedAt: null } : { remaining: countdown.duration, endsAt: null });

export const remove = (countdowns, id) => countdowns.filter((countdown) => countdown.id !== id);

/** Such as 2d 03:04:05, or 03:04:05 within a day */
export function clock(milliseconds) {
    const { days, hours, minutes, seconds } = remaining(milliseconds, 0);

    return (days ? days + 'd ' : '') + [hours, minutes, seconds].map(pad).join(':');
}

/** A short beep, where the browser allows sound without being asked */
function beep() {
    try {
        const sound = new AudioContext();
        const tone = sound.createOscillator();
        const volume = sound.createGain();

        tone.frequency.value = 880;
        volume.gain.setValueAtTime(0.15, sound.currentTime);
        volume.gain.exponentialRampToValueAtTime(0.001, sound.currentTime + 0.6);
        tone.connect(volume).connect(sound.destination);
        tone.onended = () => sound.close();
        tone.start();
        tone.stop(sound.currentTime + 0.6);
    }
    catch {
        // Silent where sound is not allowed
    }
}

/**
 * Bring the countdowns drawn by NINA's widget/countdowns view to life
 */
export function mountList(element, { storage = localStorageOrNull(), clock: now = Date.now, sound = beep } = {}) {
    if(element.ninaCountdowns) {
        return element.ninaCountdowns;
    }

    const kept = store(storage, element.dataset.ninaCountdowns || 'default');
    const form = element.querySelector('[data-countdowns-add]');
    const list = element.querySelector('[data-countdowns-list]');
    const template = element.querySelector('[data-countdowns-template]');
    const error = element.querySelector('[data-countdowns-error]');
    const dates = new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' });
    // Those already finished when the page opened, or since, so each beeps once
    const announced = new Set();
    let countdowns = kept.load();

    countdowns.filter((countdown) => isFinished(countdown, now())).forEach((countdown) => announced.add(countdown.id));

    const update = (changed) => {
        countdowns = changed;
        kept.save(countdowns);
        draw();
    };

    function draw() {
        list.replaceChildren(...countdowns.map((countdown) => {
            const row = template.content.firstElementChild.cloneNode(true);
            const toggleButton = row.querySelector('[data-countdown-action=toggle]');

            row.dataset.countdownId = countdown.id;
            row.querySelector('[data-countdown-name]').textContent = countdown.name;
            row.querySelector('[data-countdown-detail]').textContent = {
                until: () => element.dataset.untilLabel.replace(':time', dates.format(countdown.target)),
                duration: () => element.dataset.forLabel.replace(':time', clock(countdown.duration)),
                up: () => element.dataset.upLabel,
            }[countdown.kind]();

            // A countdown to a moment cannot be paused or reset
            toggleButton.hidden = countdown.kind === 'until';
            row.querySelector('[data-countdown-action=reset]').hidden = countdown.kind === 'until';
            showToggle(toggleButton, countdown.kind !== 'until' && isRunning(countdown), element.dataset);

            return row;
        }));

        element.querySelector('[data-countdowns-empty]').hidden = countdowns.length > 0;
        tick();
    }

    function tick() {
        const time = now();

        list.querySelectorAll('[data-countdown-id]').forEach((row) => {
            const countdown = countdowns.find((countdown) => countdown.id === row.dataset.countdownId);
            const rest = left(countdown, time);
            const done = isFinished(countdown, time);

            row.querySelector('[data-countdown-time]').textContent = done ? element.dataset.finishedLabel : clock(rest);
            row.classList.toggle('running', isRunning(countdown) && !done);
            row.classList.toggle('finished', done);
            // Once finished, only resetting makes sense
            row.querySelector('[data-countdown-action=toggle]').hidden = countdown.kind === 'until' || done;

            if(done && !announced.has(countdown.id)) {
                announced.add(countdown.id);
                sound();
            }

            // Reset or restarted, here or in another tab, so it beeps when it next finishes
            if(!done) {
                announced.delete(countdown.id);
            }
        });
    }

    // Shows the fields for the kind of countdown chosen
    form.addEventListener('change', (event) => {
        if(event.target.name === 'kind' || event.target === form) {
            const kind = form.elements.kind.value;

            form.querySelector('[data-countdowns-for]').hidden = kind !== 'duration';
            form.querySelector('[data-countdowns-until]').hidden = kind !== 'until';
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        const fields = form.elements;
        const kind = fields.kind.value;
        const duration = durationOf(fields.hours.value, fields.minutes.value, fields.seconds.value);
        const target = kind === 'until' ? new Date(fields.target.value).getTime() : NaN;
        const problem = {
            until: () => !Number.isFinite(target) ? 'need-time' : target <= now() ? 'need-future' : null,
            duration: () => duration > 0 ? null : 'need-time',
            up: () => null,
        }[kind]();

        error.hidden = !problem;
        error.textContent = problem ? form.dataset[problem === 'need-time' ? 'needTime' : 'needFuture'] : '';

        if(!problem && fields.name.value.trim()) {
            logUse(element, 'countdown', 'add-' + kind, element.dataset.ninaCountdowns);
            update({
                until: () => addUntil(countdowns, fields.name.value, target),
                duration: () => addDuration(countdowns, fields.name.value, duration),
                up: () => addUp(countdowns, fields.name.value),
            }[kind]());
            form.reset();
            form.dispatchEvent(new Event('change'));
            fields.name.focus();
        }
    });

    list.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-countdown-action]');
        const id = button?.closest('[data-countdown-id]')?.dataset.countdownId;

        if(id) {
            const action = button.dataset.countdownAction;

            if(action === 'reset' || action === 'remove') {
                announced.delete(id);
            }

            update({ toggle, reset, remove }[action](countdowns, id, now()));
        }
    });

    kept.onChange(() => {
        countdowns = kept.load();
        draw();
    });

    const interval = setInterval(tick, SECOND / 4);

    element.querySelector('[data-countdowns-needs-script]')?.remove();
    element.querySelector('[data-countdowns-body]').hidden = false;
    draw();

    element.ninaCountdowns = { get countdowns() { return countdowns; }, stop: () => clearInterval(interval) };

    return element.ninaCountdowns;
}

export function mountAll(root = document) {
    const within = (selector) => [...(root.matches?.(selector) ? [root] : []), ...root.querySelectorAll(selector)];

    return [...within('[data-nina-countdown]').map((element) => mount(element)), ...within('[data-nina-countdowns]').map((element) => mountList(element))];
}
