// The countdown and opening hours widgets' logic, without a browser: npm test
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { pad, remaining } from '../../resources/assets/js/modules/countdown.js';
import { clockTime, describe, localTime, status } from '../../resources/assets/js/modules/hours.js';

const at = (iso) => Date.parse(iso);

test('a countdown splits what is left into days, hours, minutes and seconds', () => {
    assert.deepEqual(remaining(at('2030-01-03T04:05:06.900Z'), at('2030-01-01T00:00:00Z')), { days: 2, hours: 4, minutes: 5, seconds: 6, done: false });
});

test('a countdown that has passed stops at nothing', () => {
    assert.deepEqual(remaining(at('2030-01-01T00:00:00Z'), at('2030-01-02T00:00:00Z')), { days: 0, hours: 0, minutes: 0, seconds: 0, done: true });
});

test('numbers are padded to two figures', () => {
    assert.equal(pad(7), '07');
});

// Monday to Friday nine to five, Saturday from six in the evening to two in the morning, closed on Sunday
const week = [[[540, 1020]], [[540, 1020]], [[540, 1020]], [[540, 1020]], [[540, 1020]], [[1080, 1560]], []];

test('the time is read in the site’s zone', () => {
    // Midnight in London on a Monday in summer is 23:00 on Sunday in UTC
    assert.deepEqual(localTime(new Date('2030-07-07T23:30:00Z'), 'Europe/London'), { day: 0, minutes: 30 });
});

test('open during its hours, until it closes', () => {
    assert.deepEqual(status(week, { day: 0, minutes: 600 }), { open: true, closes: 1020 });
});

test('closed at the moment it closes', () => {
    assert.deepEqual(status(week, { day: 0, minutes: 1020 }), { open: false, opens: { day: 1, minutes: 540 } });
});

test('closed before opening, opening later today', () => {
    assert.deepEqual(status(week, { day: 2, minutes: 480 }), { open: false, opens: { day: 0, minutes: 540 } });
});

test('still open after midnight from the day before', () => {
    assert.deepEqual(status(week, { day: 6, minutes: 60 }), { open: true, closes: 120 });
});

test('closed after a late night, opening after a closed day', () => {
    assert.deepEqual(status(week, { day: 6, minutes: 180 }), { open: false, opens: { day: 1, minutes: 540 } });
});

test('never open has no status', () => {
    assert.equal(status([[], [], [], [], [], [], []], { day: 0, minutes: 0 }), null);
});

test('times are shown on a 24 hour clock, past midnight too', () => {
    assert.deepEqual([clockTime(570), clockTime(1560)], ['09:30', '02:00']);
});

const labels = { openUntil: 'Open now, until :time', openUntilMidnight: 'Open now, until midnight', closedUntil: 'Closed, opening :day at :time', closed: 'Closed', today: 'today', tomorrow: 'tomorrow', days: 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday' };

test('open is described with when it closes', () => {
    assert.equal(describe({ open: true, closes: 1020 }, labels, 0), 'Open now, until 17:00');
});

test('closing at midnight is described as midnight', () => {
    assert.equal(describe({ open: true, closes: 1440 }, labels, 0), 'Open now, until midnight');
});

test('opening later today is described as today', () => {
    assert.equal(describe({ open: false, opens: { day: 0, minutes: 540 } }, labels, 2), 'Closed, opening today at 09:00');
});

test('opening tomorrow is described as tomorrow', () => {
    assert.equal(describe({ open: false, opens: { day: 1, minutes: 540 } }, labels, 2), 'Closed, opening tomorrow at 09:00');
});

test('opening later in the week is described by the day', () => {
    assert.equal(describe({ open: false, opens: { day: 2, minutes: 540 } }, labels, 6), 'Closed, opening Tuesday at 09:00');
});

test('never open is described as closed', () => {
    assert.equal(describe(null, labels, 0), 'Closed');
});

test('ranges that meet run on, so it says when it really closes', () => {
    const split = [[[540, 1020], [1020, 1320]], [], [], [], [], [], []];

    assert.deepEqual(status(split, { day: 0, minutes: 960 }), { open: true, closes: 1320 });
});

test('a late close runs on into the next morning’s hours', () => {
    const late = [[[1080, 1440]], [[0, 120], [540, 1020]], [], [], [], [], []];

    assert.deepEqual(status(late, { day: 0, minutes: 1200 }), { open: true, closes: 1560 });
});

test('open all day every day never closes', () => {
    const always = Array.from({ length: 7 }, () => [[0, 1440]]);

    assert.deepEqual(status(always, { day: 3, minutes: 600 }), { open: true, closes: null });
});

test('never closing is described as always open', () => {
    assert.equal(describe({ open: true, closes: null }, { ...labels, openAlways: 'Open all day, every day' }, 0), 'Open all day, every day');
});
