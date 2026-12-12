// Drives a running NINA site in a real browser, for what PHP tests cannot see: scripts
// that fail, libraries that do not load and page behaviour that needs JavaScript.
//
//   npm install --no-save playwright-core
//   NINA_URL=http://site NINA_EMAIL=admin@example.com NINA_PASSWORD=... node tests/browser/smoke.mjs
//
// The account needs to be at the top admin level. It only reads pages, apart from logging out.

import { chromium } from 'playwright-core';

const base = process.env.NINA_URL ?? 'http://localhost:8000';
const failures = [];
const check = (name, passed, detail = '') => {
    console.log(`${passed ? 'ok  ' : 'FAIL'} ${name}${detail ? ` - ${detail}` : ''}`);
    if (!passed) failures.push(name);
};

const browser = await chromium.launch({ channel: process.env.NINA_BROWSER_CHANNEL });
const page = await browser.newPage();
let errors = [];

page.on('pageerror', (error) => errors.push(error.message));
page.on('console', (message) => {
    if (message.type() === 'error' && !/Failed to load resource/.test(message.text())) {
        errors.push(message.text());
    }
});

const visit = async (path) => {
    errors = [];
    const response = await page.goto(base + path, { waitUntil: 'networkidle' });
    return response.status();
};

const pageIsClean = async (path) => {
    const status = await visit(path);
    check(`${path} loads without errors`, status < 500 && errors.length === 0, [status, ...errors].join('; ').slice(0, 300));
};

const loaded = (fragment) => page.evaluate((name) => performance.getEntriesByType('resource').some((entry) => entry.name.includes(name)), fragment);

await pageIsClean('/login');
check('public pages do not load the calendar library', !(await loaded('calendar-')));
check('public pages do not load the rich text editor', !(await loaded('tinymce-')));
check('public pages do not load DataTables', await page.evaluate(() => typeof window.$.fn.dataTable === 'undefined'));

await page.fill('input[name=email]', process.env.NINA_EMAIL);
await page.fill('input[name=password]', process.env.NINA_PASSWORD);
await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle' }), page.click('button[type=submit], input[type=submit]')]);
check('logging in works', !page.url().includes('/login'), page.url());

for (const path of ['/admin', '/admin/user', '/admin/category', '/admin/faq', '/admin/setting', '/admin/text']) {
    await pageIsClean(path);
}

await visit('/admin/user');
check('admin tables are drawn by DataTables', await page.evaluate(() => typeof window.$.fn.dataTable === 'function'));
check('admin pages without an editor skip it', !(await loaded('tinymce-')));

const labels = await page.evaluate(() => document.querySelectorAll('.form-group label:not([for])').length);
check('form labels are tied to their controls', labels === 0, `${labels} unlabelled`);

await visit('/admin/page/full');
await page.waitForSelector('.tox-tinymce', { timeout: 15000 }).catch(() => {});
check('pages with an editor load it', (await page.locator('.tox-tinymce').count()) > 0, errors.join('; ').slice(0, 300));

await pageIsClean('/calendar');
await page.waitForSelector('[id^=calendar-] [role=table]', { timeout: 10000 }).catch(() => {});
check('calendars load their library and draw', (await page.locator('[id^=calendar-] [role=table]').count()) > 0 && await loaded('calendar-'));

await visit('/admin');
check('Bootstrap 5 components are available', await page.evaluate(() => typeof window.bootstrap?.Modal === 'function' && typeof window.bootstrap?.Popover === 'function'));

const notice = await page.evaluate(() => {
    const element = document.querySelector('a.post-link');
    return element ? element.getAttribute('href') : null;
});
check('logout is a POST link', Boolean(notice));

if (notice) {
    await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle' }), page.click('a.post-link', { force: true }).catch(() => page.evaluate(() => document.querySelector('a.post-link').click()))]);
    const guest = await page.evaluate(() => fetch('/admin', { redirect: 'manual' }).then((response) => response.type));
    check('logging out works', guest === 'opaqueredirect', guest);
}

await browser.close();

if (failures.length) {
    console.log(`\n${failures.length} failed`);
    process.exit(1);
}

console.log('\nAll passed');
