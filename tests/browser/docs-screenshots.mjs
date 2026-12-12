// Takes the screenshots in the documentation, of the pretend shop and of a site with nothing to sell.
//
//   npm install --no-save playwright-core
//   php tests/browser/shop-server.php ../mysite/public/build 8123 &
//   NINA_WITHOUT=commerce,product,billing php tests/browser/shop-server.php ../mysite/public/build 8124 &
//   NINA_BROWSER_CHANNEL=chrome node tests/browser/docs-screenshots.mjs
//   composer docs
//
// Both need to be freshly started.

import { chromium } from 'playwright-core';

const [shop, site] = [process.env.NINA_URL ?? 'http://127.0.0.1:8123', process.env.NINA_SITE_URL ?? 'http://127.0.0.1:8124'];
const output = process.env.NINA_SHOTS ?? new URL('../../docs/assets/', import.meta.url).pathname;
const browser = await chromium.launch({ channel: process.env.NINA_BROWSER_CHANNEL });
const context = await browser.newContext({ viewport: { width: 1280, height: 860 }, colorScheme: 'light' });
const page = await context.newPage();
page.setDefaultTimeout(20000);

const open = (url) => page.goto(url, { waitUntil: 'networkidle' });
const shot = async (name, options = {}) => {
    await page.waitForTimeout(500);
    await page.screenshot({ path: `${output}admin-${name}.jpg`, type: 'jpeg', quality: 80, ...options });
};
const login = async (base) => {
    await open(`${base}/login`);
    await page.fill('input[name=email]', 'admin@example.invalid');
    await page.fill('input[name=password]', 'correct-password');
    await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle' }), page.locator('form').filter({ has: page.locator('input[name=password]') }).locator('[type=submit]').first().click()]);
};

await login(site);
await open(`${site}/admin`);
await shot('dashboard');
await page.getByRole('button', { name: 'Customise' }).click();
await page.getByRole('button', { name: 'Add widgets' }).click();
await page.getByRole('searchbox', { name: 'Find a widget' }).fill('visitors');
await shot('widgets');
await open(`${site}/admin/post`);
await shot('table', { clip: { x: 0, y: 0, width: 1280, height: 620 } });

// Three telephones side by side
const frames = [];
await page.setViewportSize({ width: 390, height: 780 });
for (const path of ['/admin', '/admin/post', '/admin/post/1/edit']) {
    await open(site + path);
    await page.waitForTimeout(500);
    frames.push((await page.screenshot({ type: 'png' })).toString('base64'));
}
const sheet = await context.newPage();
await sheet.setViewportSize({ width: 1280, height: 840 });
await sheet.setContent(`<body style="margin:0;display:flex;justify-content:center;gap:25px;padding:30px;background:#dfe5f0">${frames.map((frame) => `<img style="width:390px;height:780px" src="data:image/png;base64,${frame}">`).join('')}`);
await sheet.screenshot({ path: `${output}admin-telephone.jpg`, type: 'jpeg', quality: 80 });
await sheet.close();

await page.setViewportSize({ width: 1280, height: 860 });
await login(shop);
await open(`${shop}/admin/commerce`);
await shot('sales');
await open(`${shop}/admin/product`);
await page.getByRole('link', { name: 'Hat' }).click();
await page.locator('.tox-tinymce').waitFor();
await page.locator('.repeater-head button').first().click();
await page.locator('fieldset', { hasText: 'Selling' }).first().evaluate((part) => window.scrollTo(0, part.offsetTop - 170));
await shot('product');

// An order that has been paid for through the shop
await open(`${shop}/product/scarf`);
await page.getByRole('button', { name: 'Add to basket' }).click();
await page.waitForLoadState('networkidle');
await open(`${shop}/checkout`);
for (const [field, value] of Object.entries({ 'checkout-name': 'Sam Buyer', 'checkout-email': 'sam@example.invalid', 'line_1-billing': '1 High Street', 'town-billing': 'Banff', 'postcode-billing': 'AB45 1AA' })) {
    await page.fill(`#${field}`, value);
}
await page.getByRole('button', { name: 'Place order and pay' }).click();
await page.locator('#pay').click();
await page.waitForLoadState('networkidle');
await open(`${shop}/admin/order?filter=send`);
await page.locator('.records .cell-main a').first().click();
await page.getByLabel('Amount to refund').waitFor();
await shot('order');

await browser.close();
console.log('Seven screenshots taken');
