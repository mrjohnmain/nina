// Takes the widget screenshots in the documentation, drawn by tests/browser/widget-gallery.php with a built
// site's styles and scripts. It needs no running site, and the clock is fixed, so pictures only change when
// the widgets do.
//
//   npm install --no-save playwright-core
//   NINA_BROWSER_CHANNEL=chrome node tests/browser/widget-screenshots.mjs ../mysite/public/build
//   composer docs

import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { chromium } from 'playwright-core';

const root = new URL('../../', import.meta.url);
const build = process.argv[2];
const output = process.env.NINA_SHOTS ?? new URL('docs/assets/', root).pathname;

if(!build) {
    console.log('Give the public/build directory of a site that has been built.');
    process.exit(1);
}

const manifest = JSON.parse(readFileSync(join(build, 'manifest.json'), 'utf8'));
const entry = manifest['resources/js/nina-app.js'];
// The entry's own styles and those of everything it imports, such as the icons'
const stylesOf = (key, seen = new Set()) => seen.has(key) ? [] : (seen.add(key), [...(manifest[key].css ?? []), ...(manifest[key].imports ?? []).flatMap((imported) => stylesOf(imported, seen))]);
const styles = [...new Set(stylesOf('resources/js/nina-app.js'))];
const gallery = execFileSync('php', [new URL('tests/browser/widget-gallery.php', root).pathname], { encoding: 'utf8' });
const events = JSON.parse(gallery.match(/<script type="application\/json" id="calendar-events">(.*?)<\/script>/s)[1]);

const html = `<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
${styles.map((css) => `<link rel="stylesheet" href="/build/${css}">`).join('\n')}
<style>body { background: #f3f4f6; } .gallery-item { box-sizing: border-box; width: min(900px, calc(100% - 2rem)); padding: .25rem 1.5rem 1.5rem; margin: 0 auto; }</style>
</head><body>${gallery}<script type="module" src="/build/${entry.file}"></script></body></html>`;

// Timers, a checklist and notes that someone has been using
const kept = {
    'nina.timer.studio': JSON.stringify([
        { id: 'a', name: 'Throwing bowls', elapsed: 0, startedAt: Date.parse('2026-12-16T10:15:00Z') - (47 * 60 + 12) * 1000 },
        { id: 'b', name: 'Glazing', elapsed: (1 * 3600 + 20 * 60 + 5) * 1000, startedAt: null },
        { id: 'c', name: 'Packing orders', elapsed: (25 * 60 + 40) * 1000, startedAt: null },
    ]),
    'nina.checklist.firing': JSON.stringify([
        { id: 'a', text: 'Check the kiln shelves for glaze drips', done: true },
        { id: 'b', text: 'Load the bisque pieces', done: true },
        { id: 'c', text: 'Set the programme to cone 6', done: false },
        { id: 'd', text: 'Note the start time in the log', done: false },
    ]),
    'nina.notes.glazes': JSON.stringify([
        { id: 'a', title: 'Glaze tests', text: 'Celadon: 3 coats, thin at the rim.\nTenmoku breaks to rust on the edges - try it on the new mugs.\nOrder more cobalt carbonate.', updatedAt: Date.parse('2026-12-16T09:40:00Z') },
        { id: 'b', title: 'Christmas market', text: 'Stall 14. Bring the card reader and the small table.', updatedAt: Date.parse('2026-12-14T17:05:00Z') },
        { id: 'c', title: '', text: 'Call the kiln engineer about the thermocouple', updatedAt: Date.parse('2026-12-10T11:30:00Z') },
    ]),
    'nina.countdown.studio': JSON.stringify([
        { id: 'a', name: 'Bisque firing', kind: 'duration', duration: 8 * 3600 * 1000, remaining: 0, endsAt: Date.parse('2026-12-16T10:15:00Z') + (5 * 3600 + 12 * 60 + 40) * 1000 },
        { id: 'b', name: 'Wedging break', kind: 'duration', duration: 15 * 60 * 1000, remaining: (6 * 60 + 30) * 1000, endsAt: null },
        { id: 'c', name: 'Glaze drying', kind: 'duration', duration: 20 * 60 * 1000, remaining: 0, endsAt: Date.parse('2026-12-16T10:05:00Z') },
        { id: 'd', name: 'Christmas market', kind: 'until', target: Date.parse('2026-12-20T10:00:00Z') },
    ]),
};

const browser = await chromium.launch({ channel: process.env.NINA_BROWSER_CHANNEL });

async function open(viewport) {
    const context = await browser.newContext({ viewport, colorScheme: 'light', deviceScaleFactor: 1 });

    await context.clock.install({ time: new Date('2026-12-16T10:15:00Z') });
    await context.addInitScript((items) => Object.entries(items).forEach(([key, value]) => localStorage.setItem(key, value)), kept);
    await context.route('http://nina.test/**', (route) => {
        const url = new URL(route.request().url());

        if(url.pathname === '/') {
            return route.fulfill({ contentType: 'text/html', body: html });
        }

        if(url.pathname.startsWith('/build/')) {
            return route.fulfill({ path: join(build, url.pathname.slice('/build/'.length)) });
        }

        if(url.pathname === '/calendar/events/events') {
            return route.fulfill({ json: events });
        }

        return route.fulfill({ status: 204 });
    });

    const page = await context.newPage();
    const errors = [];

    page.on('pageerror', (error) => errors.push(error.message));
    page.on('console', (message) => message.type() === 'error' && errors.push(message.text()));
    await page.goto('http://nina.test/', { waitUntil: 'networkidle' });
    await page.waitForFunction(() => document.querySelector('[data-nina-calendar]').ninaCalendar);
    // The icons' font only loads once something asks for it, which the paused clock can hold up
    await page.evaluate(() => Promise.all(['900 16px "Font Awesome 7 Free"', '400 16px "Font Awesome 7 Free"'].map((font) => document.fonts.load(font))));
    await page.evaluate(() => document.fonts.ready);
    page.errors = errors;

    return page;
}

const shot = async (page, name, target = `#${name}`) => {
    await page.locator(target).scrollIntoViewIfNeeded();
    await page.waitForTimeout(300);
    await page.locator(target).screenshot({ path: `${output}widget-${name}.jpg`, type: 'jpeg', quality: 82 });
    console.log(`widget-${name}.jpg`);
};

const page = await open({ width: 1100, height: 900 });

await page.locator('#calendar .fc-dayGridMonth-button, #calendar button:has-text("Month")').first().click();
await page.waitForTimeout(300);
await shot(page, 'calendar');

for(const name of ['booking', 'countdown', 'countdowns', 'newsletter', 'poll', 'poll-results', 'opening-hours', 'feed', 'timer', 'checklist', 'notes']) {
    await shot(page, name);
}

// The dice mid-tumble, then where they land
await page.locator('#dice [data-dice-add="100"]').click();
await page.locator('#dice').scrollIntoViewIfNeeded();
await page.locator('#dice [data-dice-roll]').click();
// The throw runs on the page's own animation clock, so it is given real time as well as the paused one
await page.clock.runFor(450);
await page.waitForTimeout(480);
// The dice in the air, above the page around the widget
const box = await page.locator('#dice').boundingBox();
await page.screenshot({ path: `${output}widget-dice-rolling.jpg`, type: 'jpeg', quality: 82, clip: { x: Math.max(0, box.x - 40), y: Math.max(0, box.y - 160), width: box.width + 80, height: box.height + 160 } });
console.log('widget-dice-rolling.jpg');
await page.clock.runFor(1500);
await page.waitForTimeout(1500);
await shot(page, 'dice');

// Last, as the map's frame comes from OpenStreetMap
await page.locator('#map iframe').scrollIntoViewIfNeeded();
await page.waitForTimeout(4000);
await shot(page, 'map');

// The calendar, dice and booking on a telephone, side by side
const phone = await open({ width: 390, height: 780 });
const frames = [];

for(const name of ['calendar', 'dice', 'booking']) {
    if(name === 'dice') {
        await phone.locator('#dice [data-dice-roll]').click();
        await phone.clock.runFor(1300);
    }

    await phone.locator(`#${name}`).scrollIntoViewIfNeeded();
    frames.push((await phone.locator(`#${name}`).screenshot({ type: 'png' })).toString('base64'));
}

const sheet = await (await browser.newContext({ viewport: { width: 1300, height: 900 } })).newPage();

await sheet.setContent(`<body style="margin:0;background:#e5e7eb;display:flex;gap:28px;padding:28px;align-items:flex-start">${frames.map((frame) => `<img src="data:image/png;base64,${frame}" style="width:390px;border-radius:24px;box-shadow:0 8px 24px rgba(0,0,0,.18)">`).join('')}</body>`);
await sheet.screenshot({ path: `${output}widget-telephone.jpg`, type: 'jpeg', quality: 82, fullPage: true });
console.log('widget-telephone.jpg');

const errors = [...page.errors, ...phone.errors];

await browser.close();

if(errors.length) {
    console.log('Script errors: ' + errors.join('; '));
    process.exit(1);
}
