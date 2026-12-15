// The poll widget's sending of a vote, without a browser: npm test
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { vote } from '../../resources/assets/js/modules/poll.js';

const form = { action: '/widget/poll/1' };
globalThis.FormData = class { constructor(given) { this.given = given; } };

const answer = (status, body) => async () => ({ ok: status < 400, status, text: async () => body, json: async () => JSON.parse(body) });

test('a counted vote brings back the results', async () => {
    assert.deepEqual(await vote(form, answer(200, '<p>Results</p>')), { results: '<p>Results</p>' });
});

test('a refused vote brings back the reason', async () => {
    assert.deepEqual(await vote(form, answer(422, JSON.stringify({ errors: { option: ['You have already voted in this poll.'] } }))), { error: 'You have already voted in this poll.' });
});

test('a failure without a reason brings back none', async () => {
    assert.deepEqual(await vote(form, answer(500, 'Server error')), { error: null });
});

test('the vote is sent as a background request from this site', async () => {
    let sent;

    await vote(form, async (url, options) => { sent = [url, options.method, options.headers['X-Requested-With'], options.credentials]; return { ok: true, text: async () => '' }; });

    assert.deepEqual(sent, ['/widget/poll/1', 'POST', 'XMLHttpRequest', 'same-origin']);
});

test('a vote that ends up somewhere else is a failure, not results', async () => {
    const redirected = async () => ({ ok: true, redirected: true, status: 200, text: async () => '<html>The whole page</html>', json: async () => { throw new Error(); } });

    assert.deepEqual(await vote(form, redirected), { error: null });
});

test('the vote asks for JSON, so a refusal comes back with its reason', async () => {
    let accept;

    await vote(form, async (url, options) => { accept = options.headers.Accept; return { ok: true, text: async () => '' }; });

    assert.equal(accept, 'application/json');
});
