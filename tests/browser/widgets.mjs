// NINA's browser widgets in a real browser: the timer, dice, checklist, notes, countdown and opening hours.
// It draws their real views with tests/browser/widget-page.php, so needs no site:
//
//   npm install --no-save playwright-core
//   NINA_BROWSER_CHANNEL=chrome node tests/browser/widgets.mjs

import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { chromium } from 'playwright-core';

const root = new URL('../../', import.meta.url);
const widgets = execFileSync('php', [new URL('tests/browser/widget-page.php', root).pathname], { encoding: 'utf8' });
const start = ['timer', 'dice', 'checklist', 'notes', 'countdown', 'hours']
    .map((name) => `import('/modules/${name}.js').then((widget) => widget.mountAll());`).join('\n');
const html = `<!doctype html><html lang="en"><body>${widgets}<script type="module">${start}</script></body></html>`;

const failures = [];
const check = (name, passed, detail = '') => {
    console.log(`${passed ? 'ok  ' : 'FAIL'} ${name}${detail ? ` - ${detail}` : ''}`);
    if (!passed) failures.push(name);
};

const browser = await chromium.launch({ channel: process.env.NINA_BROWSER_CHANNEL });
const errors = [];

async function context(options = {}) {
    const made = await browser.newContext(options);

    await made.route('http://nina.test/**', (route) => {
        const path = new URL(route.request().url()).pathname;

        return path.startsWith('/modules/')
            ? route.fulfill({ contentType: 'text/javascript', body: readFileSync(new URL('resources/assets/js' + path, root)) })
            : route.fulfill({ contentType: 'text/html', body: html });
    });

    return made;
}

async function open(within) {
    const page = await within.newPage();

    page.on('pageerror', (error) => errors.push(error.message));
    await page.goto('http://nina.test/');
    await page.waitForSelector('#notes [data-notes-body]:not([hidden])');

    return page;
}

const seconds = (text) => text.split(':').reduce((sum, part) => sum * 60 + Number(part), 0);
const main = await context();
const page = await open(main);

// Timer

{
    const timer = page.locator('#timer');
    const time = (row = 0) => timer.locator('[data-timer-time]').nth(row).textContent();

    check('the timer replaces the note that it needs JavaScript', (await timer.locator('[data-timer-needs-script]').count()) === 0);
    await timer.locator('input[name=name]').fill('Writing');
    await timer.locator('[type=submit]').click();
    check('a new timer runs at once', (await timer.locator('[data-timer-toggle]').getAttribute('aria-pressed')) === 'true');

    await timer.locator('input[name=name]').fill('<img src=x onerror="window.injected=1">');
    await timer.locator('[type=submit]').click();
    check('a timer name is shown as text', (await timer.locator('[data-timer-name]').nth(1).textContent()).startsWith('<img') && !(await page.evaluate(() => window.injected)));

    await page.waitForTimeout(1200);
    check('a running timer counts', seconds(await time()) >= 1, await time());

    await timer.locator('[data-timer-action=toggle]').first().click();
    const stoppedAt = await time();
    await page.waitForTimeout(1200);
    check('a stopped timer stays still', (await time()) === stoppedAt);

    const running = seconds(await time(1));
    await page.goto('about:blank');
    await page.waitForTimeout(1500);
    await page.goto('http://nina.test/');
    await page.waitForSelector('#timer [data-timer-id]');
    check('timers are kept after leaving the page', (await timer.locator('[data-timer-id]').count()) === 2 && (await time()) === stoppedAt);
    check('a running timer keeps counting while away', seconds(await time(1)) >= running + 1, `${running} then ${await time(1)}`);

    const other = await open(main);
    await other.locator('#timer [data-timer-action=remove]').nth(1).click();
    await page.waitForFunction(() => document.querySelectorAll('#timer [data-timer-id]').length === 1, null, { timeout: 3000 }).catch(() => {});
    check('a change in another tab shows here', (await timer.locator('[data-timer-id]').count()) === 1);
    await other.close();
}

// Dice

{
    const dice = page.locator('#dice');
    const landed = () => dice.locator('[data-dice-tray] .nina-dice-landed-die');

    check('the dice start with what they were given', (await dice.locator('[data-dice-summary]').textContent()) === '2d6 + 1d20');
    check('each die to choose is drawn in its shape', (await dice.locator('[data-dice-add] svg polygon, [data-dice-add] svg rect').count()) >= 7);

    await dice.locator('[data-dice-roll]').click();
    check('rolling throws the dice across the page, above it', (await page.locator('body > .nina-dice-throw .nina-die.flying').count()) === 3);
    check('nothing is chosen or rolled again while they are in the air', await dice.locator('[data-dice-roll]').isDisabled() && await dice.locator('[data-dice-add="6"]').isDisabled() && await dice.locator('[data-dice-clear]').isDisabled());

    await page.waitForFunction(() => !document.querySelector('.nina-dice-throw') && document.querySelector('#dice [data-dice-total]').textContent.match(/^\d+$/), null, { timeout: 5000 });
    const rolled = await landed().evaluateAll((groups) => groups.map((group) => Number(group.title.split(': ')[1])));
    check('each die lands on one of its faces', rolled.length === 3 && rolled.slice(0, 2).every((value) => value >= 1 && value <= 6) && rolled[2] >= 1 && rolled[2] <= 20, rolled.join(', '));
    check('the total adds the dice', Number(await dice.locator('[data-dice-total]').textContent()) === rolled.reduce((a, b) => a + b, 0));
    check('the total stands out once rolled', await dice.locator('[data-dice-total-box]').evaluate((box) => box.classList.contains('has-total')));
    check('the roll is announced to screen readers', (await dice.locator('[data-dice-announce]').textContent()).startsWith('2d6 + 1d20: '));
    check('the roll goes in the history', (await dice.locator('[data-dice-history] li').count()) === 1);

    await dice.locator('[data-dice-clear]').click();
    check('clearing leaves nothing to roll', (await landed().count()) === 0 && await dice.locator('[data-dice-roll]').isDisabled());

    await dice.locator('[data-dice-add="100"]').click();
    await dice.locator('[data-dice-add="6"]').click();
    await dice.locator('[data-dice-add="6"]').click();
    check('clicking a die adds one, shown on it', (await dice.locator('[data-dice-summary]').textContent()) === '2d6 + 1d100' && (await dice.locator('[data-dice-add="6"] [data-dice-count]').textContent()) === '2');

    await dice.locator('[data-dice-roll]').click();
    await page.waitForFunction(() => !document.querySelector('.nina-dice-throw') && document.querySelector('#dice [data-dice-total]').textContent.match(/^\d+$/), null, { timeout: 5000 });
    const pair = dice.locator('.nina-dice-landed-die.pair');
    const faces = await pair.locator('text').allTextContents();
    const percent = Number((await pair.getAttribute('title')).split(': ')[1]);
    check('a D100 lands as a tens die and a units die', faces.length === 2 && /^\d0$/.test(faces[0]) && /^\d$/.test(faces[1]) && percent === ((Number(faces[0]) + Number(faces[1])) || 100), faces.join(' ') + ' = ' + percent);

    const still = await context({ reducedMotion: 'reduce' });
    const calm = await open(still);
    await calm.locator('#dice [data-dice-roll]').click();
    check('with reduced motion the dice land at once, without being thrown', (await calm.locator('.nina-dice-throw').count()) === 0 && /^\d+$/.test(await calm.locator('#dice [data-dice-total]').textContent()));
    await still.close();
}

// Checklist

{
    const list = page.locator('#checklist');
    const add = async (text) => {
        await list.locator('input[name=text]').fill(text);
        await list.locator('[type=submit]').click();
    };

    await add('Tickets');
    await add('Passport');
    await list.locator('[data-checklist-done]').first().check();
    check('ticking shows progress', (await list.locator('[data-checklist-progress]').textContent()) === '1 of 2 done');

    await list.locator('[data-checklist-action=up]').nth(1).click();
    check('items can be put in order', (await list.locator('[data-checklist-text]').allTextContents()).join() === 'Passport,Tickets');

    await page.reload();
    await page.waitForSelector('#checklist [data-checklist-id]');
    check('the list is kept after leaving the page', (await list.locator('[data-checklist-text]').allTextContents()).join() === 'Passport,Tickets' && await list.locator('[data-checklist-done]').nth(1).isChecked());

    await list.locator('[data-checklist-clear]').click();
    check('clearing takes the finished items', (await list.locator('[data-checklist-text]').allTextContents()).join() === 'Passport');

    const twin = page.locator('#checklist-twin');
    await add('Tent');
    check('the same list twice on a page keeps in step', (await twin.locator('[data-checklist-text]').allTextContents()).join() === 'Passport,Tent');
    await twin.locator('input[name=text]').fill('Torch');
    await twin.locator('[type=submit]').click();
    check('neither copy of a list loses the other’s items', (await list.locator('[data-checklist-text]').allTextContents()).join() === 'Passport,Tent,Torch');
}

// A widget added after the page loaded starts when given to window.nina.widgets, or to mountAll, itself

{
    const started = await page.evaluate(async () => {
        const later = document.getElementById('later').content.firstElementChild.cloneNode(true);

        document.body.append(later);
        (await import('/modules/dice.js')).mountAll(later);

        return !later.querySelector('[data-dice-body]').hidden && later.querySelector('[data-dice-summary]').textContent;
    });

    check('a widget added later starts when it is given itself', started === '1d4', String(started));
}

// Notes

{
    const notes = page.locator('#notes');

    check('with no notes it says so', await notes.locator('[data-notes-empty]').isVisible());
    await notes.locator('[data-notes-new]').click();
    await notes.locator('[data-notes-title]').fill('Shopping');
    await notes.locator('[data-notes-text]').fill('Milk\nEggs');
    await page.waitForTimeout(600);
    check('a note says it is saved once typing pauses', (await notes.locator('[data-notes-status]').textContent()) === 'Saved');
    check('a note is listed by its title', (await notes.locator('[data-note-id]').first().textContent()).includes('Shopping'));

    await notes.locator('[data-notes-new]').click();
    await notes.locator('[data-notes-text]').fill('Call the vet\nabout the dog');
    await notes.locator('[data-notes-text]').blur();
    check('a note without a title is listed by its first line', (await notes.locator('[data-note-id]').first().textContent()).includes('Call the vet'));

    await notes.locator('[data-note-id]', { hasText: 'Shopping' }).click();
    check('choosing a note opens it to edit', (await notes.locator('[data-notes-text]').inputValue()) === 'Milk\nEggs');

    await page.reload();
    await page.waitForSelector('#notes [data-notes-body]:not([hidden])');
    check('notes are kept after leaving the page', (await notes.locator('[data-note-id]').count()) === 2);

    page.once('dialog', (dialog) => dialog.accept());
    await notes.locator('[data-notes-delete]').click();
    check('a note can be deleted', (await notes.locator('[data-note-id]').count()) === 1);

    // Typing in one tab while another deletes that same note loses neither the typing nor any other note
    const other = await open(main);
    other.on('dialog', (dialog) => dialog.accept());
    await notes.locator('[data-notes-new]').click();
    await notes.locator('[data-notes-title]').fill('Typing here');
    await page.waitForTimeout(600);
    await notes.locator('[data-notes-text]').pressSequentially('still typing', { delay: 10 });
    await other.locator('#notes [data-note-id]', { hasText: 'Typing here' }).click();
    await other.locator('#notes [data-notes-delete]').click();
    await page.waitForTimeout(700);
    await other.close();
    const kept = await page.evaluate(() => JSON.parse(localStorage.getItem('nina.notes.test')).map((note) => note.title + ':' + note.text).sort());
    check('typing into a note deleted in another tab keeps the typing, and every other note', kept.length === 2 && kept.includes('Typing here:still typing'), kept.join(' | '));
}

// The visitor's own countdowns

{
    const countdowns = page.locator('#countdowns');
    const add = async (name, amount, unit = 'seconds') => {
        await countdowns.locator('input[value=duration]').check({ force: true });
        await countdowns.locator('input[name=name]').fill(name);
        await countdowns.locator(`input[name=${unit}]`).fill(String(amount));
        await countdowns.locator('[type=submit]').click();
    };

    await add('Tea', 2);
    check('a new countdown waits to be started', (await countdowns.locator('[data-countdown-time]').textContent()) === '00:00:02');

    await countdowns.locator('[data-countdown-action=toggle]').click();
    await page.waitForTimeout(2600);
    check('a started countdown finishes', (await countdowns.locator('[data-countdown-time]').textContent()) === 'Finished');
    check('a finished countdown offers only a reset', !(await countdowns.locator('[data-countdown-action=toggle]').isVisible()) && await countdowns.locator('[data-countdown-action=reset]').isVisible());

    await countdowns.locator('[data-countdown-action=reset]').click();
    check('resetting brings back the whole length', (await countdowns.locator('[data-countdown-time]').textContent()) === '00:00:02');

    await add('Pasta', 10, 'minutes');
    await countdowns.locator('[data-countdown-action=toggle]').nth(1).click();
    await page.waitForTimeout(1300);
    await countdowns.locator('[data-countdown-action=toggle]').nth(1).click();
    const paused = await countdowns.locator('[data-countdown-time]').nth(1).textContent();
    await page.waitForTimeout(1200);
    check('a paused countdown stays still', (await countdowns.locator('[data-countdown-time]').nth(1).textContent()) === paused && paused < '00:10:00', paused);

    await countdowns.locator('input[value=until]').check({ force: true });
    await countdowns.locator('input[name=name]').fill('Yesterday');
    await countdowns.locator('input[name=target]').fill('2000-01-01T09:00');
    await countdowns.locator('[type=submit]').click();
    check('a countdown to a time already past is refused', await countdowns.locator('[data-countdowns-error]').isVisible());

    await countdowns.locator('input[name=name]').fill('New year');
    await countdowns.locator('input[name=target]').fill(`${new Date().getFullYear() + 1}-01-01T00:00`);
    await countdowns.locator('[type=submit]').click();
    check('a countdown to a moment runs at once, without a pause button', (await countdowns.locator('[data-countdown-id]').count()) === 3 && !(await countdowns.locator('[data-countdown-action=toggle]').nth(2).isVisible()));

    await countdowns.locator('input[value=up]').check({ force: true });
    check('counting up needs no length or time', !(await countdowns.locator('[data-countdowns-for]').isVisible()) && !(await countdowns.locator('[data-countdowns-until]').isVisible()));
    await countdowns.locator('input[name=name]').fill('Client work');
    await countdowns.locator('[type=submit]').click();
    const work = countdowns.locator('[data-countdown-id]').nth(3);
    check('a new count up waits at zero', (await work.locator('[data-countdown-time]').textContent()) === '00:00:00');
    await work.locator('[data-countdown-action=toggle]').click();
    await page.waitForTimeout(1300);
    check('a started count up counts up', (await work.locator('[data-countdown-time]').textContent()) >= '00:00:01', await work.locator('[data-countdown-time]').textContent());

    await page.reload();
    await page.waitForSelector('#countdowns [data-countdown-id]');
    check('countdowns are kept after leaving the page', (await countdowns.locator('[data-countdown-time]').nth(1).textContent()) === paused);
}

// Dice to roll without choosing

{
    const fixed = page.locator('#fixed-dice');

    check('fixed dice have nothing to choose or clear', !(await fixed.locator('.nina-dice-palette').isVisible()) && (await fixed.locator('[data-dice-clear]').count()) === 0);
    await fixed.locator('[data-dice-roll]').click();
    await page.waitForFunction(() => !document.querySelector('.nina-dice-throw') && document.querySelector('#fixed-dice [data-dice-total]').textContent.match(/^\d+$/), null, { timeout: 5000 });
    const value = Number(await fixed.locator('[data-dice-total]').textContent());
    check('fixed dice roll', value >= 1 && value <= 6, String(value));
}

// Countdown and opening hours

{
    const countdown = page.locator('#countdown');

    check('the countdown counts down', Number(await countdown.locator('[data-countdown-part=seconds]').textContent()) <= 3);
    await page.waitForSelector('#countdown [data-countdown-done]:not([hidden])', { timeout: 6000 }).catch(() => {});
    check('the countdown says when it has come', await countdown.locator('[data-countdown-done]').isVisible());

    check('the opening hours say it is open', (await page.locator('#hours [data-hours-status]').textContent()) === 'Open now, until midnight', await page.locator('#hours [data-hours-status]').textContent());
}

check('no script errors', errors.length === 0, errors.join('; '));

await browser.close();

if (failures.length) {
    console.log(`\n${failures.length} failed`);
    process.exit(1);
}
