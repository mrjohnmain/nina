// Uses the admin area's Vue pages in a real browser: the dashboard, tables, forms, uploads and search.
//
//   npm install --no-save playwright-core
//   NINA_CSP=enforce php tests/browser/shop-server.php ../mysite/public/build &
//   NINA_BROWSER_CHANNEL=chrome node tests/browser/panel.mjs
//
// It needs the pretend shop from shop-server.php, freshly started, so never touches a real one.

import { chromium } from 'playwright-core';

const base = process.env.NINA_URL ?? 'http://127.0.0.1:8123';
const failures = [];
const check = (name, passed, detail = '') => {
    console.log(`${passed ? 'ok  ' : 'FAIL'} ${name}${!passed && detail ? ` - ${detail}` : ''}`);
    if (!passed) failures.push(name);
};

const browser = await chromium.launch({ channel: process.env.NINA_BROWSER_CHANNEL });
const page = await (await browser.newContext({ viewport: { width: 1366, height: 900 }, colorScheme: 'light' })).newPage();
page.setDefaultTimeout(15000);
const errors = [];

page.on('pageerror', (error) => errors.push(`${page.url()}: ${error.message}`));
page.on('console', (message) => {
    if (message.type() === 'error' && !/Failed to load resource/.test(message.text())) errors.push(`${page.url()}: ${message.text()}`);
});
page.on('response', (response) => {
    if (response.status() >= 500) errors.push(`${response.status()} ${response.url()}`);
});

const open = (path) => page.goto(base + path, { waitUntil: 'networkidle' });
const toast = (text) => page.locator('.toast-note', { hasText: text }).first().waitFor().then(() => true, () => false);
const heading = (text) => page.getByRole('heading', { level: 1, name: text }).waitFor().then(() => true, () => false);
const save = (name = 'Save') => page.getByRole('button', { name, exact: true }).click();

await open('/login');
await page.fill('input[name=email]', 'admin@example.invalid');
await page.fill('input[name=password]', 'correct-password');
await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle' }), page.locator('form').filter({ has: page.locator('input[name=password]') }).locator('[type=submit]').first().click()]);

// The dashboard
await open('/admin');
check('the dashboard says what is waiting', await page.locator('.attention').getByText('open help ticket').isVisible());
check('the period can be changed', await page.getByRole('button', { name: 'Last 7 days' }).click().then(() => page.waitForURL(/range=7-days/)).then(() => true, () => false));
const chart = page.getByRole('region', { name: 'Visitors over time' });
await chart.locator('.plot').focus();
await page.keyboard.press('ArrowLeft');
check('a chart can be read with the keyboard', /This period/.test(await chart.locator('.tip').innerText()));
await chart.getByRole('button').click();
check('a chart can be shown as a table', (await chart.locator('tbody tr').count()) === 7);
await page.locator('.attention').getByText('draft post').click();
check('what is waiting leads to it', await page.locator('.records tbody tr').first().innerText().then((text) => text.includes('Notes for the new year')) && (await page.locator('.records tbody tr').count()) === 1);

check('every page has a footer', await page.locator('.panel-footer').getByRole('link', { name: 'First House on the Left' }).isVisible());

// Choosing what is on it
await open('/admin');
const widgets = () => page.locator('.widget').evaluateAll((all) => all.map((one) => one.querySelector('section').getAttribute('aria-label')));
const saved = () => page.waitForResponse((response) => Boolean(response.request().redirectedFrom()?.url().endsWith('/admin/dashboard'))).then((response) => response.finished()).then(() => page.waitForTimeout(100));
const tools = (name) => page.getByRole('group', { name: `Change ${name}` });
const start = await widgets();
await page.getByRole('button', { name: 'Customise' }).click();
await page.getByRole('button', { name: 'Add widgets' }).click();
await page.getByRole('searchbox', { name: 'Find a widget' }).fill('browsers');
await Promise.all([saved(), page.getByRole('button', { name: 'Add Browsers' }).click()]);
await page.locator('.library-panel').getByRole('button', { name: 'Remove Browsers' }).waitFor();
await page.keyboard.press('Escape');
check('a widget can be added', (await widgets()).at(-1) === 'Browsers' && (await page.getByRole('region', { name: 'Browsers' }).getByText('Safari').isVisible()));
await Promise.all([saved(), tools('Browsers').getByRole('button', { name: 'earlier' }).click()]);
check('a widget can be moved with the keyboard', (await widgets()).at(-2) === 'Browsers' && (await page.evaluate(() => document.activeElement.getAttribute('aria-label'))) === 'Move Browsers earlier');
await Promise.all([saved(), tools('Browsers').getByRole('combobox').selectOption('full')]);
await Promise.all([saved(), tools('Needs attention').getByRole('button', { name: 'Remove' }).click()]);
const before = await widgets();
// Tall enough for both ends to be in sight, as scrolling between them would let go
await page.setViewportSize({ width: 1366, height: 3000 });
await Promise.all([saved(), page.locator('.widget-handle').first().dragTo(page.locator('.widget').nth(2))]);
check('a widget can be dragged later', (await widgets())[2] === before[0], (await widgets()).join());
await Promise.all([saved(), tools('Browsers').locator('.widget-handle').dragTo(page.locator('.widget').first())]);
check('a widget can be dragged earlier', (await widgets())[0] === 'Browsers', (await widgets()).join());
await page.setViewportSize({ width: 1366, height: 900 });
await page.getByRole('button', { name: 'Done' }).click();
const ended = await widgets();
await open('/admin');
check('the dashboard is kept', (await widgets()).join() === ended.join() && ended.length === before.length && !ended.includes('Needs attention'));
const [grid, wide] = await Promise.all(['.widgets', '.widget >> nth=0'].map((selector) => page.locator(selector).first().evaluate((element) => element.clientWidth)));
check('a widget can be made wider', wide === grid, `${wide} of ${grid}`);
await page.getByRole('button', { name: 'Customise' }).click();
await page.getByRole('button', { name: 'Start again' }).click();
await Promise.all([saved(), page.locator('dialog').getByRole('button', { name: 'Start again' }).click()]);
check('it can be started again', await page.locator('.attention').waitFor().then(async () => (await widgets()).join() === start.join(), () => false));

// A table
await open('/admin/user');
check('a table has pages', await page.getByRole('link', { name: 'Next' }).click().then(() => page.getByText(/^21 to/).waitFor()).then(() => true, () => false));
await page.getByRole('searchbox').fill('customer@');
check('a table can be searched', await page.getByText('1 to 1 of 1').waitFor().then(() => true, () => false));
await page.getByRole('searchbox').fill('100%');
check('symbols in a search mean themselves', await page.getByText('Nothing matches.').waitFor().then(() => true, () => false));
await page.getByRole('button', { name: 'Show everything' }).click();
await page.getByRole('columnheader', { name: 'Name' }).getByRole('button').click();
check('a table can be sorted', await page.locator('th[aria-sort=descending]').waitFor().then(() => true, () => false));

// A new post
await open('/admin/post');
await page.getByRole('link', { name: 'New post' }).click();
await heading('New post');
await save('Create');
check('what is missing is said', await page.locator('.field.wrong', { hasText: 'Title' }).locator('.field-error').waitFor().then(() => true, () => false));
await page.getByLabel('Title', { exact: false }).first().fill('Café & knitting: a guide');
check('a reference follows the title', (await page.getByLabel('Reference').inputValue()) === 'cafe-knitting-a-guide');
await page.frameLocator('.tox-edit-area iframe').locator('body').fill('Cast on forty stitches.');
// An image within the text, which goes to the server as soon as it is chosen
await page.getByRole('button', { name: 'Insert/edit image' }).click();
await page.locator('.tox-dialog').getByRole('tab', { name: 'Upload' }).click();
await page.locator('.tox-dialog input[type=file]').setInputFiles({ name: 'in-text.png', mimeType: 'image/png', buffer: Buffer.from((await page.evaluate(() => document.createElement('canvas').toDataURL('image/png'))).split(',')[1], 'base64') });
await page.locator('.tox-dialog').getByRole('button', { name: 'Save' }).click({ timeout: 10000 });
await page.frameLocator('.tox-edit-area iframe').locator('img').waitFor();
await page.getByLabel('Add a tag').fill('wool, needles');
await page.keyboard.press('Enter');
const pixel = Buffer.from((await page.evaluate(() => { const canvas = document.createElement('canvas'); canvas.getContext('2d').fillRect(0, 0, 300, 150); return canvas.toDataURL('image/png'); })).split(',')[1], 'base64');
await page.locator('.drop input').setInputFiles({ name: 'wool.png', mimeType: 'image/png', buffer: pixel });
await page.locator('.images li').waitFor();
await page.getByLabel('Active').check();
await save('Create');
check('a post can be created', await toast('Post created') && await page.waitForURL(/post\/\d+\/edit/).then(() => true, () => false), page.url());
await open(new URL(page.url()).pathname);
check('its text was saved', (await page.frameLocator('.tox-edit-area iframe').locator('body').innerText()).includes('Cast on forty stitches.'));
check('an image in its text was kept', /\/image\//.test(await page.frameLocator('.tox-edit-area iframe').locator('img').getAttribute('src')) && await page.frameLocator('.tox-edit-area iframe').locator('img').evaluate((image) => image.decode().then(() => true, () => false)));
check('its tags were saved', (await page.locator('.tag').allInnerTexts()).join().replace(/\s/g, '') === 'wool,needles', (await page.locator('.tag').allInnerTexts()).join());
check('its image was saved', (await page.locator('.images li').count()) === 1);
check('its image can be seen', await page.locator('.images img').evaluate((image) => image.complete && image.naturalWidth > 0));

// Changing it
await page.getByLabel('Subtitle').fill('For beginners');
check('changes are pointed out', await page.locator('.unsaved').isVisible());
let asked = false;
page.once('dialog', (dialog) => { asked = true; dialog.dismiss(); });
await page.locator('.back').click();
check('leaving asks first', asked && /edit$/.test(page.url()));
await page.locator('.images button').click();
for (const button of await page.locator('.tag button').all()) await page.locator('.tag button').first().click();
await page.keyboard.press('ControlOrMeta+s');
check('a post can be saved from the keyboard', await toast('Post updated'));
await page.locator('.unsaved').waitFor({ state: 'detached' });
await open(new URL(page.url()).pathname);
check('its subtitle was changed', (await page.getByLabel('Subtitle').inputValue()) === 'For beginners');
check('its last tags and image can be removed', (await page.locator('.tag').count()) === 0 && (await page.locator('.images li').count()) === 0);

// Changing your mind about an image
await page.locator('.drop input').setInputFiles({ name: 'again.png', mimeType: 'image/png', buffer: pixel });
await page.locator('.images li').waitFor();
await page.locator('.images li button').click();
await page.locator('.drop input').setInputFiles({ name: 'again.png', mimeType: 'image/png', buffer: pixel });
await page.locator('.images li').waitFor();
// A mistake elsewhere must not lose it
await page.getByLabel('Title', { exact: true }).fill('');
await save();
await page.locator('.field-error').first().waitFor();
check('an image is still there after a mistake', (await page.locator('.images li').count()) === 1);
await page.getByLabel('Title', { exact: true }).fill('Café & knitting: a guide');
await page.frameLocator('.tox-edit-area iframe').locator('body').click();
await page.keyboard.press('ControlOrMeta+s');
await page.locator('.unsaved').waitFor({ state: 'detached' });
check('the keyboard also saves from within the text', true);
await open(new URL(page.url()).pathname);
check('an image that was removed and put back is kept', (await page.locator('.images li').count()) === 1);

// Deleting it
await page.getByRole('button', { name: 'Delete' }).click();
await page.locator('dialog').getByRole('button', { name: 'Delete' }).click();
check('a post can be deleted', await toast('Post deleted') && await heading('Posts') && (await page.getByText('Café & knitting').count()) === 0);

await page.getByRole('searchbox').fill('wool');
await page.waitForURL(/search=wool/);
await page.waitForTimeout(400);
check('and only says so once', (await page.locator('.toast-note', { hasText: 'Post deleted' }).count()) <= 1);

// A page, whose parts depend on its template
await open('/admin/page/create');
check('a page starts with one part', (await page.locator('.field-richtext').count()) === 1);
await page.getByLabel('Template').selectOption({ label: 'Three Text Areas' });
check('a template can have more', (await page.locator('.field-richtext').count()) === 3);

// A user
await open('/admin/user/2/edit');
await page.getByLabel('Town').fill('Banff');
await page.getByLabel('New password', { exact: true }).fill('short');
await save();
check('a bad password is refused', await page.locator('.field.wrong', { hasText: 'New password' }).first().waitFor().then(() => true, () => false));
await page.getByLabel('New password', { exact: true }).fill('');
await page.getByLabel('Level').selectOption({ label: 'Admin' });
check('only admins can be notified', await page.getByLabel('Email them notifications').isVisible());
await save();
await toast('User updated');
await open('/admin/user/2/edit');
check('an address and level are saved', (await page.getByLabel('Town').inputValue()) === 'Banff' && (await page.getByLabel('Level').inputValue()) === '2');

// Finding things
await page.keyboard.press('ControlOrMeta+k');
await page.getByRole('combobox', { name: 'Find' }).fill('jumpers');
await page.getByRole('option', { name: 'How our jumpers are knitted' }).waitFor();
await page.keyboard.press('Enter');
check('the search finds a record', await heading('How our jumpers are knitted'));
await page.keyboard.press('ControlOrMeta+k');
await page.getByRole('combobox', { name: 'Find' }).fill('vouchers');
await page.keyboard.press('Enter');
await page.waitForURL(/admin\/voucher/);
check('the search finds a page', await heading('Vouchers'));
await page.keyboard.press('ControlOrMeta+k');
check('the search can be opened again', await page.getByRole('combobox', { name: 'Find' }).isVisible());
await page.keyboard.press('Escape');

// Putting things in order
for (const name of ['How do I wash it?', 'Where are you?']) {
    await open('/admin/faq/create');
    await page.getByLabel('Question').fill(name);
    await save('Create');
    await toast('created');
}
await open('/admin/faq');
const questions = () => page.locator('.records .cell-main').allInnerTexts();
await page.getByRole('button', { name: 'Move Where are you? up' }).click();
await toast('order has been saved');
await open('/admin/faq');
check('questions can be put in order', (await questions())[0] === 'Where are you?', (await questions()).join());

// A form and its fields
await open('/admin/form/create');
await page.getByLabel('Name').fill('Contact us');
await page.getByLabel('Add a word or phrase').fill('cheap pills, casino');
await page.keyboard.press('Enter');
await save('Create');
check('a new form leads to its fields', await heading('Fields for Contact us'));
await page.getByRole('link', { name: 'New field' }).click();
await page.getByLabel('Name').fill('Your message');
await page.getByLabel('Kind').selectOption({ label: 'Several lines' });
check('what does not apply is not asked', !(await page.getByLabel('Must be a number').isVisible()));
await save('Create');
await page.getByRole('link', { name: 'Details' }).click();
await page.locator('.tag').waitFor().catch(() => {});
check('words that hold back a response are kept', (await page.locator('.tag').allInnerTexts()).join().includes('cheap pills, casino'));

// Rows within a record, with images of their own
await open('/admin/product-option-type');
await page.getByRole('link', { name: 'Size' }).click();
await page.getByRole('button', { name: 'Add a value' }).click();
await page.locator('.repeater > li').last().getByLabel('Name').fill('Extra Large');
check('a row has a reference too', (await page.locator('.repeater > li').last().getByLabel('Reference').inputValue()) === 'extra-large');
await save();
await toast('updated');
await open('/admin/product/1/edit');
await page.getByRole('button', { name: 'Add an option' }).click();
const option = page.locator('.repeater > li').first();
await option.locator('select').selectOption({ label: 'Size - Extra Large' });
await option.getByLabel('Quantity').fill('7');
await option.locator('.drop input').setInputFiles({ name: 'large.png', mimeType: 'image/png', buffer: pixel });
await option.locator('.images li').waitFor();
await page.getByRole('button', { name: 'Size - Extra Large' }).first().click();
await page.getByRole('button', { name: 'Size - Extra Large' }).first().click();
check('a row keeps its image while it is closed', (await option.locator('.images li').count()) === 1);
await save();
await toast('updated');
await save();
await page.waitForTimeout(800);
await open('/admin/product/1/edit');
check('an option is saved once, however often the form is', (await page.locator('.repeater > li').count()) === 1, `${await page.locator('.repeater > li').count()}`);
// Slow enough to type while it is being saved
await page.route('**/admin/product/1', async (route) => { await new Promise((resolve) => { setTimeout(resolve, 1200); }); await route.continue(); });
await page.getByLabel('Abstract').fill('First');
await page.getByRole('button', { name: 'Add an option' }).click();
await page.locator('.repeater > li').last().locator('select').selectOption({ label: 'Size - Small' });
await save();
await page.getByLabel('Abstract').fill('Typed while saving');
await page.locator('.unsaved').waitFor();
await toast('updated');
await page.waitForTimeout(400);
check('what is typed while saving is kept', (await page.getByLabel('Abstract').inputValue()) === 'Typed while saving' && await page.locator('.unsaved').isVisible());
await page.unroute('**/admin/product/1');
await save();
await page.locator('.unsaved').waitFor({ state: 'detached' });
await open('/admin/product/1/edit');
check('and does not save a new row twice', (await page.locator('.repeater > li').count()) === 2 && (await page.getByLabel('Abstract').inputValue()) === 'Typed while saving', `${await page.locator('.repeater > li').count()}`);
await page.getByRole('button', { name: 'Remove Size - Small' }).click();
await page.getByRole('button', { name: 'Size - Extra Large' }).first().click();
check('an option keeps what it was given', (await option.getByLabel('Quantity').inputValue()) === '7' && await option.locator('.images img').evaluate((image) => image.decode().then(() => image.naturalWidth > 0, () => false)));
await page.getByRole('button', { name: 'Remove Size - Extra Large' }).click();
await save();
await toast('updated');
await open('/admin/product/1/edit');
check('an option can be removed', (await page.locator('.repeater > li').count()) === 0);

// Stock that changes while a form is open, which a mistake in the form must not put back
await open('/admin/product/1/edit');
const other = await page.context().newPage();
await other.goto(`${base}/admin/product/1/edit`, { waitUntil: 'networkidle' });
await other.getByLabel('Quantity').fill('3');
await other.getByRole('button', { name: 'Save', exact: true }).click();
await other.locator('.toast-note').waitFor();
await other.close();
const name = await page.getByLabel('Name').inputValue();
await page.getByLabel('Name').fill('');
await save();
await page.locator('.field-error').first().waitFor();
await page.getByLabel('Name').fill(name);
await save();
await toast('updated');
await open('/admin/product/1/edit');
check('stock that changed meanwhile is left alone', (await page.getByLabel('Quantity').inputValue()) === '3', await page.getByLabel('Quantity').inputValue());

// Help
await open('/admin/help');
await page.getByRole('link', { name: 'Where is my hat?' }).click();
await page.getByRole('button', { name: 'Send reply' }).click();
check('an empty reply is refused', await page.locator('.field-error').waitFor().then(() => true, () => false));
await page.getByLabel('Message').fill('It was sent today.');
await page.getByLabel('Attach a file').setInputFiles({ name: 'receipt.txt', mimeType: 'text/plain', buffer: Buffer.from('Posted') });
await page.getByRole('button', { name: 'Send reply' }).click();
check('a ticket can be answered, with a file', await page.locator('.thread').getByText('receipt.txt').waitFor().then(() => true, () => false) && (await page.getByLabel('Message').inputValue()) === '');
await page.getByRole('button', { name: 'Close ticket' }).click();
await page.locator('dialog').getByRole('button', { name: 'Close ticket' }).click();
check('a ticket can be closed', await toast('closed'));

// Invitations
await open('/admin/registration-token/create');
await page.getByLabel('Email', { exact: true }).fill('invited@example.invalid');
await save('Create');
await toast('Invitation created');
await open('/pretend/mail');
check('an invitation is emailed', (await page.content()).includes('invited@example.invalid'));

// Changing images
await open('/admin/image-modifier');
await page.locator('.drop input').setInputFiles({ name: 'big.png', mimeType: 'image/png', buffer: pixel });
await page.locator('.images li').waitFor();
await page.getByLabel('Widest').fill('50');
await page.getByRole('button', { name: 'Convert' }).click();
const [download] = await Promise.all([page.waitForEvent('download'), page.getByRole('link', { name: 'Download them' }).click()]);
check('changed images can be downloaded', download.suggestedFilename().endsWith('.zip'));

// Updating NINA, with a pretend release, as there is no repository to ask
const release = { current_label: '2.0.0', committed_at_formatted: '1 Jan 2026', commit_short: 'abc1234', latest_tag: '2.1.0', newer_available: true, is_branch: false, remote_error: null, tags: [{ name: '2.1.0', composer_compatible: true }, { name: 'old', composer_compatible: false }] };
let upgrading = false;
let asked_for = null;
await open('/admin');
await page.route('**/admin/version/release', async (route) => {
    if (route.request().method() === 'POST') {
        asked_for = route.request().postDataJSON().tag;
        upgrading = true;
    }

    const answer = await route.fetch({ method: 'GET', postData: undefined });
    const body = await answer.json();
    Object.assign(body.props, { status: release, problem_reading: null, can_upgrade: !upgrading, busy: upgrading, upgrade: upgrading ? { status: 'running', step: 'Updating the database', tag: '2.1.0' } : null });
    await route.fulfill({ response: answer, json: body });
});
await page.route('**/admin/version/status', (route) => route.fulfill({ json: { status: 'running', step: 'Updating the database' } }));
await page.locator('.shell-rail').getByText('Site').click();
await page.locator('.shell-pages').getByText('Updates').click();
check('a newer release is pointed out', await page.getByText('NINA 2.1.0 is available').waitFor().then(() => true, () => false) && (await page.getByLabel('Release').inputValue()) === '2.1.0');
await page.getByRole('button', { name: 'Upgrade', exact: true }).click();
check('an upgrade is not started without asking', asked_for === null);
await page.locator('dialog').getByRole('button', { name: 'Upgrade' }).click();
check('an upgrade says how it is going', await page.getByText('Updating the database').waitFor().then(() => true, () => false) && asked_for === '2.1.0' && await page.getByRole('button', { name: 'Upgrade', exact: true }).isDisabled());
await page.unroute('**/admin/version/release');
await page.unroute('**/admin/version/status');

// A page that a site has added
await open('/pretend/admin');
await page.locator('.tox-tinymce').waitFor();
check('a page of a site\'s own has the navigation, Bootstrap and its scripts', await page.locator('.shell-rail').isVisible() && (await page.evaluate(() => typeof window.bootstrap?.Modal === 'function' && Boolean(document.querySelector('.ts-wrapper')))));
check('it can have charts like NINA\'s', (await page.getByRole('region', { name: 'Made' }).locator('.ranked li').count()) === 2 && await page.getByRole('region', { name: 'By month' }).locator('.bar').first().isVisible());
await page.getByRole('link', { name: 'Open' }).click();
check('it can open a modal', await page.locator('.modal.show input[name=name]').waitFor().then(() => true, () => false));

// Both themes
await open('/admin');
await page.getByRole('button', { name: 'Use the dark theme' }).click();
await open('/admin');
check('the theme that was chosen is kept', (await page.evaluate(() => document.documentElement.getAttribute('data-bs-theme'))) === 'dark');

// A telephone
await page.setViewportSize({ width: 375, height: 800 });
for (const path of ['/admin', '/admin/commerce', '/admin/post', '/admin/post/1/edit', '/admin/page/create', '/admin/user', '/admin/user/2/edit', '/admin/product/1/edit', '/admin/order', '/admin/order/1', '/admin/help/1', '/admin/faq', '/admin/form/1/field', '/admin/visit', '/admin/log/access', '/admin/image-modifier']) {
    await open(path);
    if (/post|page|product/.test(path) && /edit|create/.test(path)) await page.locator('.tox-tinymce').first().waitFor();
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
    check(`${path} fits a telephone`, overflow <= 0, `${overflow}px too wide`);
}
await open('/admin/user');
await page.getByRole('button', { name: 'Users' }).click();
await page.getByRole('link', { name: 'Invitations' }).click();
check('the menu leads to the rest of an area', await heading('Invitations').then((found) => found || page.url().includes('registration-token')));

// An expired session
await open('/admin/post');
await page.context().clearCookies();
await page.locator('.shell-rail').getByText('Home').click();
check('someone whose session has ended is asked to log in', await page.waitForURL(/login/).then(() => true, () => false), page.url());

check('nothing went wrong on any page', errors.length === 0, errors.join('; ').slice(0, 900));

await browser.close();

if (failures.length) {
    console.log(`\n${failures.length} failed`);
    process.exit(1);
}

console.log('\nAll passed');
