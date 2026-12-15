// The dice widget's logic, without a browser: npm test
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { addDie, breakdown, describe, dieSvg, faces, isMax, isMin, MOST_OF_ONE, parseNotation, percentile, randomBelow, roll, rollDie, SIDES, tidy } from '../../resources/assets/js/modules/dice.js';

// Gives the words in turn, as crypto.getRandomValues would give random ones
const words = (...values) => (array) => { array[0] = values.shift(); };

test('every kind of die is offered', () => {
    assert.deepEqual(SIDES, [4, 6, 8, 10, 12, 20, 100]);
});

test('a random word becomes a number below the limit', () => {
    assert.equal(randomBelow(6, words(13)), 1);
});

test('words that would bias the lowest numbers are thrown away', () => {
    // 2^32 is 4 more than a multiple of 6, so the top 4 words are redrawn
    assert.equal(randomBelow(6, words(2 ** 32 - 1, 2 ** 32 - 4, 7)), 1);
});

test('a die rolls from one to its number of sides', () => {
    assert.deepEqual([rollDie(20, words(0)).value, rollDie(20, words(19)).value], [1, 20]);
});

test('real rolls stay on the die', () => {
    for(const sides of SIDES) {
        for(let i = 0; i < 500; i++) {
            const { value } = rollDie(sides);

            assert.ok(Number.isInteger(value) && value >= 1 && value <= sides, `d${sides} rolled ${value}`);
        }
    }
});

test('every face of a real die comes up', () => {
    const seen = new Set(Array.from({ length: 2000 }, () => rollDie(6).value));

    assert.deepEqual([...seen].sort(), [1, 2, 3, 4, 5, 6]);
});

// Percentile dice

test('a D100 is a tens die and a units die read together', () => {
    assert.deepEqual(percentile(words(4, 7)), { tens: 40, units: 7, value: 47 });
});

test('00 and 0 on percentile dice make 100', () => {
    assert.deepEqual(percentile(words(0, 0)), { tens: 0, units: 0, value: 100 });
});

test('00 and 1 on percentile dice make 1', () => {
    assert.equal(percentile(words(0, 1)).value, 1);
});

test('90 and 9 on percentile dice make 99', () => {
    assert.equal(percentile(words(9, 9)).value, 99);
});

test('every number from 1 to 100 comes from exactly one pair of faces', () => {
    const values = [];

    for(let tens = 0; tens < 10; tens++) {
        for(let units = 0; units < 10; units++) {
            values.push(percentile(words(tens, units)).value);
        }
    }

    assert.deepEqual(values.sort((a, b) => a - b), Array.from({ length: 100 }, (_, index) => index + 1));
});

test('a D100 shows as its two dice, the tens with two figures', () => {
    assert.deepEqual(faces({ sides: 100, tens: 0, units: 7, value: 7 }), [{ sides: 100, label: '00' }, { sides: 100, label: '7' }]);
});

test('any other die shows as one', () => {
    assert.deepEqual(faces({ sides: 20, value: 13 }), [{ sides: 20, label: '13' }]);
});

test('100 is the highest a D100 can roll', () => {
    assert.deepEqual([isMax({ sides: 100, value: 100 }), isMin({ sides: 100, value: 1 })], [true, true]);
});

// Choosing and rolling

test('clicking a die adds one of it', () => {
    assert.deepEqual(addDie(addDie({}, 6), 6), { 6: 2 });
});

test('there can be only so many of one die', () => {
    assert.equal(addDie({ 6: MOST_OF_ONE }, 6)[6], MOST_OF_ONE);
});

test('counts keep only real dice and sensible numbers', () => {
    assert.deepEqual(tidy({ 6: '2', 7: 3, 20: -1, 100: 2.7, 4: 99 }), { 4: MOST_OF_ONE, 6: 2, 100: 2 });
});

test('dice are described in notation, smallest first', () => {
    assert.equal(describe({ 20: 1, 6: 2 }), '2d6 + 1d20');
});

test('a roll has every die asked for, and their total', () => {
    const result = roll({ 6: 2, 20: 1, 100: 1 }, words(0, 5, 19, 3, 2));

    assert.deepEqual(result, { dice: [{ sides: 6, value: 1 }, { sides: 6, value: 6 }, { sides: 20, value: 20 }, { sides: 100, tens: 30, units: 2, value: 32 }], total: 59, description: '2d6 + 1d20 + 1d100' });
});

test('the breakdown totals each kind of die', () => {
    assert.deepEqual(breakdown([{ sides: 6, value: 3 }, { sides: 6, value: 5 }, { sides: 20, value: 12 }]), ['d6: 3 + 5 = 8', 'd20: 12']);
});

test('notation is read, adding up the same die', () => {
    assert.deepEqual(parseNotation('2d6 + D20 + 1d6'), { 6: 3, 20: 1 });
});

test('notation for dice that do not exist is ignored', () => {
    assert.deepEqual(parseNotation('3d7+d100'), { 100: 1 });
});

// Drawing

test('each die is drawn in its own shape, with its number', () => {
    for(const sides of SIDES) {
        const svg = dieSvg(sides, 7);

        assert.ok(svg.startsWith('<svg') && svg.includes('>7</text>') && (sides === 6 ? svg.includes('<rect') : svg.includes('<polygon')), `d${sides}`);
    }
});

test('each drawing has a shading of its own, so several can share a page', () => {
    assert.notEqual(dieSvg(6, 1).match(/id="([^"]+)"/)[1], dieSvg(6, 1).match(/id="([^"]+)"/)[1]);
});

test('the highest face is drawn in gold', () => {
    assert.ok(dieSvg(20, 20, { max: true }).includes('#f2b705'));
});

test('a drawing only ever shows numbers', () => {
    assert.ok(dieSvg(6, '<img onerror=x>').includes('></text>'));
});
