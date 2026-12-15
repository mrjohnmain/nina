// The visitor's own countdowns, without a browser: npm test
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { addDuration, addUntil, addUp, clock, durationOf, isFinished, isRunning, left, parse, remove, reset, start, stop, store, toggle } from '../../resources/assets/js/modules/countdown.js';

const MINUTE = 60 * 1000;
const pasta = (changes = {}) => ({ id: 'a', name: 'Pasta', kind: 'duration', duration: 10 * MINUTE, remaining: 10 * MINUTE, endsAt: null, ...changes });
const holiday = { id: 'b', name: 'Holiday', kind: 'until', target: 1000 * MINUTE };

test('a length of time is read from hours, minutes and seconds', () => {
    assert.equal(durationOf('1', '2', '3'), ((60 + 2) * 60 + 3) * 1000);
});

test('blank or nonsense parts of a length count as nothing', () => {
    assert.equal(durationOf('', 'x', '-5'), 0);
});

test('a new countdown for a length of time waits to be started', () => {
    assert.deepEqual(addDuration([], '  Pasta  ', 10 * MINUTE, 'a'), [pasta()]);
});

test('a new countdown to a moment is running', () => {
    assert.equal(isRunning(addUntil([], 'Holiday', 1000 * MINUTE, 'b')[0]), true);
});

test('a waiting countdown keeps all its time', () => {
    assert.equal(left(pasta(), 999 * MINUTE), 10 * MINUTE);
});

test('a started countdown counts down from when it started', () => {
    const started = start([pasta()], 'a', 0)[0];

    assert.equal(left(started, 3 * MINUTE), 7 * MINUTE);
});

test('pausing keeps what was left', () => {
    assert.deepEqual(stop(start([pasta()], 'a', 0), 'a', 4 * MINUTE)[0], pasta({ remaining: 6 * MINUTE }));
});

test('starting again carries on from what was left', () => {
    const paused = pasta({ remaining: 6 * MINUTE });

    assert.equal(left(start([paused], 'a', 100 * MINUTE)[0], 101 * MINUTE), 5 * MINUTE);
});

test('a finished countdown cannot be started again without a reset', () => {
    assert.deepEqual(start([pasta({ remaining: 0 })], 'a', 0), [pasta({ remaining: 0 })]);
});

test('a countdown that runs out while away has finished', () => {
    assert.equal(left(start([pasta()], 'a', 0)[0], 60 * MINUTE), 0);
});

test('toggling starts and pauses', () => {
    const started = toggle([pasta()], 'a', 0);

    assert.deepEqual([isRunning(started[0]), isRunning(toggle(started, 'a', MINUTE)[0])], [true, false]);
});

test('resetting goes back to the whole length, waiting', () => {
    assert.deepEqual(reset(start([pasta({ remaining: 0 })], 'a', 0), 'a'), [pasta()]);
});

test('a countdown to a moment cannot be paused or reset', () => {
    assert.deepEqual(reset(stop([holiday], 'b', 0), 'b'), [holiday]);
});

test('removing takes only that countdown', () => {
    assert.deepEqual(remove([pasta(), holiday], 'a'), [holiday]);
});

test('time left is shown with days when there are some', () => {
    assert.deepEqual([clock(((26 * 60 + 3) * 60 + 4) * 1000), clock(65 * 1000)], ['1d 02:03:04', '00:01:05']);
});

test('countdowns survive leaving the page', () => {
    const items = {};
    const storage = { getItem: (key) => items[key] ?? null, setItem: (key, value) => { items[key] = value; } };

    store(storage, 'kitchen').save([pasta(), holiday]);

    assert.deepEqual(store(storage, 'kitchen').load(), [pasta(), holiday]);
});

test('malformed countdowns are left out', () => {
    assert.deepEqual(parse(JSON.stringify([pasta(), pasta({ id: 'c', duration: 0 }), { id: 'd', name: 'x', kind: 'until' }, holiday])), [pasta(), holiday]);
});

// Counting up from zero, as a work timer

const work = (changes = {}) => ({ id: 'w', name: 'Client work', kind: 'up', elapsed: 0, startedAt: null, ...changes });

test('a new one counting up starts at zero, waiting', () => {
    assert.deepEqual(addUp([], ' Client work ', 'w'), [work()]);
});

test('counting up runs from when it started', () => {
    assert.equal(left(start([work()], 'w', 0)[0], 5 * MINUTE), 5 * MINUTE);
});

test('pausing a count up keeps its time, and starting carries on from it', () => {
    const paused = stop(start([work()], 'w', 0), 'w', 5 * MINUTE);

    assert.deepEqual([paused[0], left(start(paused, 'w', 100 * MINUTE)[0], 102 * MINUTE)], [work({ elapsed: 5 * MINUTE }), 7 * MINUTE]);
});

test('counting up never finishes', () => {
    assert.equal(isFinished(start([work()], 'w', 0)[0], 9999 * MINUTE), false);
});

test('resetting a count up goes back to zero', () => {
    assert.deepEqual(reset(start([work({ elapsed: 5 })], 'w', 0), 'w'), [work()]);
});

test('toggling a count up starts and pauses it', () => {
    const started = toggle([work()], 'w', 0);

    assert.deepEqual([isRunning(started[0]), isRunning(toggle(started, 'w', MINUTE)[0])], [true, false]);
});

test('a count up survives leaving the page', () => {
    assert.deepEqual(parse(JSON.stringify([work({ elapsed: 5, startedAt: 10 }), work({ id: 'x', elapsed: -1 })])), [work({ elapsed: 5, startedAt: 10 })]);
});
