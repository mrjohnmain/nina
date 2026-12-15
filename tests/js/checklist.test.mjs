// The checklist and notes widgets' logic, without a browser: npm test
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { add, clearDone, move, parse, progress, remove, store, toggle } from '../../resources/assets/js/modules/checklist.js';

const item = (id, done = false) => ({ id, text: 'Item ' + id, done });

function memoryStorage() {
    const items = {};

    return { getItem: (key) => items[key] ?? null, setItem: (key, value) => { items[key] = String(value); } };
}

test('an item is added, not done', () => {
    assert.deepEqual(add([], '  Pack  ', 'a'), [{ id: 'a', text: 'Pack', done: false }]);
});

test('a blank item is not added', () => {
    assert.deepEqual(add([item('a')], '   '), [item('a')]);
});

test('an item is kept short', () => {
    assert.equal(add([], 'x'.repeat(500), 'a')[0].text.length, 200);
});

test('ticking an item marks it done, and again undone', () => {
    assert.deepEqual(toggle(toggle([item('a')], 'a'), 'a'), [item('a')]);
});

test('removing takes only that item', () => {
    assert.deepEqual(remove([item('a'), item('b')], 'a'), [item('b')]);
});

test('clearing takes the done items', () => {
    assert.deepEqual(clearDone([item('a', true), item('b')]), [item('b')]);
});

test('an item moves up', () => {
    assert.deepEqual(move([item('a'), item('b'), item('c')], 'c', -1).map((i) => i.id), ['a', 'c', 'b']);
});

test('the first item cannot move up', () => {
    assert.deepEqual(move([item('a'), item('b')], 'a', -1).map((i) => i.id), ['a', 'b']);
});

test('the last item cannot move down', () => {
    assert.deepEqual(move([item('a'), item('b')], 'b', 1).map((i) => i.id), ['a', 'b']);
});

test('progress counts what is done', () => {
    assert.deepEqual(progress([item('a', true), item('b')]), { done: 1, total: 2 });
});

test('malformed items are left out', () => {
    assert.deepEqual(parse(JSON.stringify([item('a'), { id: 'b', text: 'x', done: 'yes' }, null])), [item('a')]);
});

test('a list survives leaving the page', () => {
    const storage = memoryStorage();

    store(storage, 'packing').save([item('a')]);

    assert.deepEqual(store(storage, 'packing').load(), [item('a')]);
});

test('two of the same list on one page hear each other’s changes', () => {
    const storage = memoryStorage();
    const first = store(storage, 'packing');
    const second = store(storage, 'packing');
    let heard = 0;

    second.onChange(() => heard++);
    first.onChange(() => assert.fail('a list hears its own changes'));
    first.save([item('a')]);

    assert.equal(heard, 1);
});

test('a different list does not hear the change', () => {
    const storage = memoryStorage();
    let heard = 0;

    store(storage, 'other').onChange(() => heard++);
    store(storage, 'camping').save([item('a')]);

    assert.equal(heard, 0);
});
