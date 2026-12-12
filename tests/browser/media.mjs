// Chooses images from the media library, on a site whose records have them from there.
//
//   npm install --no-save playwright-core
//   NINA_MEDIA=1 NINA_CSP=enforce php tests/browser/shop-server.php ../mysite/public/build &
//   NINA_BROWSER_CHANNEL=chrome node tests/browser/media.mjs
//
// It needs the pretend shop from shop-server.php, freshly started, so never touches a real one.

import { chromium } from 'playwright-core';

const base = process.env.NINA_URL ?? 'http://127.0.0.1:8123';
let failed = 0;
const check = (name, passed) => {
    console.log(`${passed ? 'ok  ' : 'FAIL'} ${name}`);
    if (!passed) failed++;
};

const browser = await chromium.launch({ channel: process.env.NINA_BROWSER_CHANNEL });
const page = await browser.newPage();
page.setDefaultTimeout(15000);
page.on('pageerror', (error) => check(`${page.url()}: ${error.message}`, false));
const open = (path) => page.goto(base + path, { waitUntil: 'networkidle' });
const picture = async (colour) => Buffer.from(await page.evaluate((fill) => {
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');
    context.fillStyle = fill;
    context.fillRect(0, 0, 300, 150);

    return canvas.toDataURL('image/png').split(',')[1];
}, colour), 'base64');
const press = (name) => page.getByRole('button', { name, exact: true }).click();

await open('/login');
await page.fill('input[name=email]', 'admin@example.invalid');
await page.fill('input[name=password]', 'correct-password');
await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle' }), page.locator('form').filter({ has: page.locator('input[name=password]') }).locator('[type=submit]').first().click()]);

for (const [name, colour] of [['Red', '#c00'], ['Blue', '#00c']]) {
    await open('/admin/media/create');
    await page.locator('.drop input').setInputFiles({ name: `${name}.png`, mimeType: 'image/png', buffer: await picture(colour) });
    await page.locator('.images li').waitFor();
    await page.getByLabel('Name').fill(name);
    await press('Create');
    await page.waitForURL(/media\/\d+\/edit/);
}

await open('/admin/post/create');
await page.getByLabel('Title', { exact: true }).fill('With pictures');
await press('Choose from the media library');
await page.locator('dialog[open] .library label').nth(1).waitFor();
check('the library is listed, with its images', (await page.locator('.library label').count()) === 2 && await page.locator('.library img').first().evaluate((image) => image.decode().then(() => true, () => false)));
await page.locator('.library').getByText('Red').click();
await page.locator('.library').getByText('Blue').click();
await press('Use these');
await page.locator('.images li').nth(1).waitFor();
await press('Feature Blue');
await press('Create');
await page.waitForURL(/post\/\d+\/edit/);
await page.locator('.images li').nth(1).waitFor();
check('a new record keeps what was chosen for it', (await page.locator('.images li').count()) === 2);
check('and which is featured', (await page.locator('.images li.featured img').getAttribute('alt')) === 'Blue');
await press('Choose from the media library');
await page.locator('dialog[open] .library label').nth(1).waitFor();
check('what it has is already chosen', (await page.locator('.library input:checked').count()) === 2);
await page.locator('.library').getByText('Red').click();
await press('Use these');
await page.waitForFunction(() => document.querySelectorAll('.images li').length === 1);
await open(new URL(page.url()).pathname);
await page.locator('.images li').waitFor();
check('one can be taken away, without changing which is featured', (await page.locator('.images li').count()) === 1 && (await page.locator('.images li.featured').count()) === 1);

await press('Choose from the media library');
await page.locator('dialog[open] .library label').nth(1).waitFor();
await page.locator('dialog[open] .drop input').setInputFiles({ name: 'Green.png', mimeType: 'image/png', buffer: Buffer.from((await page.evaluate(() => document.createElement('canvas').toDataURL('image/png'))).split(',')[1], 'base64') });
await page.locator('dialog[open] .library label').nth(2).waitFor();
await press('Use these');
await page.locator('.images li').nth(1).waitFor();
check('a new image can be added to the library from a record', (await page.locator('.images li').count()) === 2);

await open('/admin/media/create');
for (const [name, colour] of [['first', '#00c'], ['second', '#c00']]) {
    await page.locator('.drop input').setInputFiles({ name: `${name}.png`, mimeType: 'image/png', buffer: await picture(colour) });
    await page.getByRole('button', { name: `Remove ${name}.png` }).waitFor();
}
await page.getByLabel('Name').fill('One of them');
await press('Create');
await page.waitForURL(/media\/\d+\/edit/);
await page.locator('.images img').first().waitFor();
const [red, , blue] = await page.locator('.images img').first().evaluate(async (image) => {
    await image.decode();
    const context = document.createElement('canvas').getContext('2d');
    // The middle, as there may be space around it
    context.drawImage(image, image.naturalWidth / 2, image.naturalHeight / 2, 1, 1, 0, 0, 1, 1);

    return [...context.getImageData(0, 0, 1, 1).data];
});
check(`something with one image only keeps the last (${await page.locator('.images li').count()} kept, red ${red}, blue ${blue})`, (await page.locator('.images li').count()) === 1 && red > 150 && blue < 100);

await browser.close();
console.log(failed ? `\n${failed} failed` : '\nAll passed');
process.exit(failed ? 1 : 0);
