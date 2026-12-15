// The notes widget's logic, without a browser: npm test
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { add, edit, MOST, MOST_NOTES, newestFirst, parse, remove, store, titleOf } from '../../resources/assets/js/modules/notes.js';

const note = (id, changes = {}) => ({ id, title: 'Note ' + id, text: 'Text ' + id, updatedAt: 1, ...changes });

function memoryStorage(items = {}) {
    return { getItem: (key) => items[key] ?? null, setItem: (key, value) => { items[key] = String(value); } };
}

test('a new note is empty and comes first', () => {
    assert.deepEqual(add([note('a')], 5, 'b'), [{ id: 'b', title: '', text: '', updatedAt: 5 }, note('a')]);
});

test('there can only be so many notes', () => {
    const many = Array.from({ length: MOST_NOTES }, (_, index) => note(String(index)));

    assert.equal(add(many, 5).length, MOST_NOTES);
});

test('editing changes only that note, and when it changed', () => {
    assert.deepEqual(edit([note('a'), note('b')], 'b', { text: 'New' }, 9), [note('a'), note('b', { text: 'New', updatedAt: 9 })]);
});

test('editing keeps a note to its limit', () => {
    assert.equal(edit([note('a')], 'a', { text: 'x'.repeat(MOST + 5) }, 2)[0].text.length, MOST);
});

test('deleting takes only that note', () => {
    assert.deepEqual(remove([note('a'), note('b')], 'a'), [note('b')]);
});

test('the most recently changed come first', () => {
    assert.deepEqual(newestFirst([note('a', { updatedAt: 1 }), note('b', { updatedAt: 3 }), note('c', { updatedAt: 2 })]).map((n) => n.id), ['b', 'c', 'a']);
});

test('a note without a title is known by its first line', () => {
    assert.equal(titleOf(note('a', { title: ' ', text: 'Shopping\nMilk' })), 'Shopping');
});

test('notes survive leaving the page', () => {
    const storage = memoryStorage();

    store(storage, 'ideas').save([note('a')]);

    assert.deepEqual(store(storage, 'ideas').load(), [note('a')]);
});

test('the first version’s single notepad becomes a note', () => {
    assert.deepEqual(store(memoryStorage({ 'nina.notes.ideas': 'Remember the milk' }), 'ideas').load(), [{ id: 'notepad', title: '', text: 'Remember the milk', updatedAt: 0 }]);
});

test('nothing kept is no notes', () => {
    assert.deepEqual(store(memoryStorage(), 'ideas').load(), []);
});

test('malformed notes are left out', () => {
    assert.deepEqual(parse(JSON.stringify([note('a'), { id: 'b', title: 1, text: '', updatedAt: 1 }, null])), [note('a')]);
});

test('notes are kept in memory where storage is refused', () => {
    const notes = store(null, 'ideas');

    notes.save([note('a')]);

    assert.deepEqual(notes.load(), [note('a')]);
});

test('a first-version notepad holding a list of numbers is kept as a note', () => {
    assert.deepEqual(store(memoryStorage({ 'nina.notes.ideas': '[1, 2, 3]' }), 'ideas').load(), [{ id: 'notepad', title: '', text: '[1, 2, 3]', updatedAt: 0 }]);
});

test('saving says whether the browser kept it', () => {
    const full = { getItem: () => null, setItem() { throw new Error('QuotaExceededError'); } };

    assert.deepEqual([store(memoryStorage(), 'ideas').save([note('a')]), store(full, 'ideas').save([note('a')])], [true, false]);
});
