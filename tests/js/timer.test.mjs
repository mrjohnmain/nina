// The timer widget's logic, without a browser: node --test tests/js
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { add, elapsed, format, parse, remove, reset, start, stop, storageKey, store, toggle, total } from '../../resources/assets/js/modules/timer.js';

const MINUTE = 60 * 1000;
const running = (overrides = {}) => ({ id: 'a', name: 'Writing', elapsed: 0, startedAt: 1000, ...overrides });
const stopped = (overrides = {}) => ({ id: 'b', name: 'Reading', elapsed: 5000, startedAt: null, ...overrides });

function memoryStorage(initial = {}) {
    const items = { ...initial };

    return { items, getItem: (key) => items[key] ?? null, setItem: (key, value) => { items[key] = String(value); } };
}

test('a running timer counts from when it started', () => {
    assert.equal(elapsed(running({ elapsed: 500 }), 3000), 2500);
});

test('a stopped timer keeps what it had', () => {
    assert.equal(elapsed(stopped(), 99999), 5000);
});

test('a clock set back does not count backwards', () => {
    assert.equal(elapsed(running(), 0), 0);
});

test('time reads as hours, minutes and seconds', () => {
    assert.equal(format(((1 * 60 + 2) * 60 + 3) * 1000 + 999), '1:02:03');
});

test('a day or more still reads in hours', () => {
    assert.equal(format(25 * 60 * MINUTE), '25:00:00');
});

test('the total adds every timer', () => {
    assert.equal(total([running(), stopped()], 2000), 6000);
});

test('a new timer starts running at once', () => {
    assert.deepEqual(add([], '  Writing  ', 1000, 'a'), [running()]);
});

test('a new timer name is kept short', () => {
    assert.equal(add([], 'x'.repeat(200), 0, 'a')[0].name.length, 80);
});

test('new timers get different IDs', () => {
    const timers = add(add([], 'One', 1000), 'Two', 1000);

    assert.notEqual(timers[0].id, timers[1].id);
});

test('stopping keeps the time so far', () => {
    assert.deepEqual(stop([running()], 'a', 4000), [running({ elapsed: 3000, startedAt: null })]);
});

test('starting again carries on from the time so far', () => {
    assert.equal(elapsed(start([stopped()], 'b', 10000)[0], 12000), 7000);
});

test('starting a running timer does not lose time', () => {
    assert.deepEqual(start([running()], 'a', 9000), [running()]);
});

test('toggling starts a stopped timer', () => {
    assert.equal(toggle([stopped()], 'b', 10000)[0].startedAt, 10000);
});

test('toggling stops a running timer', () => {
    assert.equal(toggle([running()], 'a', 10000)[0].startedAt, null);
});

test('resetting a running timer keeps it running from now', () => {
    assert.deepEqual(reset([running({ elapsed: 700 })], 'a', 5000), [running({ startedAt: 5000 })]);
});

test('resetting a stopped timer leaves it stopped at nothing', () => {
    assert.deepEqual(reset([stopped()], 'b', 5000), [stopped({ elapsed: 0 })]);
});

test('removing takes only that timer', () => {
    assert.deepEqual(remove([running(), stopped()], 'a'), [stopped()]);
});

test('changes leave the timers given alone', () => {
    const timers = Object.freeze([Object.freeze(running())]);

    assert.doesNotThrow(() => stop(reset(toggle(timers, 'a', 2000), 'a', 3000), 'a', 4000));
});

test('stored timers are read back', () => {
    assert.deepEqual(parse(JSON.stringify([running(), stopped()])), [running(), stopped()]);
});

test('a damaged store reads as no timers', () => {
    assert.deepEqual(parse('{not json'), []);
});

test('a store that is not a list reads as no timers', () => {
    assert.deepEqual(parse('{"id":"a"}'), []);
});

test('malformed timers are left out', () => {
    assert.deepEqual(parse(JSON.stringify([running(), { id: 'c', name: 'Bad', elapsed: -1, startedAt: null }, { id: 1, name: 'Bad', elapsed: 0, startedAt: null }, null, stopped({ startedAt: 'soon' })])), [running()]);
});

test('each reference keeps its own timers', () => {
    assert.equal(storageKey('project-a'), 'nina.timer.project-a');
});

test('saved timers survive leaving the page', () => {
    const storage = memoryStorage();

    store(storage, 'a').save([running()]);

    assert.deepEqual(store(storage, 'a').load(), [running()]);
});

test('different references do not share timers', () => {
    const storage = memoryStorage();

    store(storage, 'a').save([running()]);

    assert.deepEqual(store(storage, 'b').load(), []);
});

test('timers are kept in memory where storage is refused', () => {
    const refusing = { getItem() { throw new Error('denied'); }, setItem() { throw new Error('denied'); } };
    const timers = store(refusing, 'a');

    timers.save([running()]);

    assert.deepEqual(timers.load(), [running()]);
});

test('timers are kept in memory where there is no storage', () => {
    const timers = store(null, 'a');

    timers.save([running()]);

    assert.deepEqual(timers.load(), [running()]);
});
