// Buys something in a real browser, from the product's page to the emails, then sends and refunds it.
//
//   npm install --no-save playwright-core
//   php tests/browser/shop-server.php ../mysite/public/build &
//   NINA_BROWSER_CHANNEL=chrome node tests/browser/shop.mjs
//
// It needs the pretend shop from shop-server.php, freshly started, so never touches a real one.

import { chromium } from 'playwright-core';

const base = process.env.NINA_URL ?? 'http://127.0.0.1:8123';
const shots = process.env.NINA_SHOTS;
const failures = [];
const check = (name, passed, detail = '') => {
    console.log(`${passed ? 'ok  ' : 'FAIL'} ${name}${!passed && detail ? ` - ${detail}` : ''}`);
    if (!passed) failures.push(name);
};

const browser = await chromium.launch({ channel: process.env.NINA_BROWSER_CHANNEL });
const context = await browser.newContext({ viewport: { width: 1200, height: 900 } });
const page = await context.newPage();
page.setDefaultTimeout(10000);
const errors = [];

page.on('pageerror', (error) => errors.push(`${page.url()}: ${error.message}`));
page.on('response', (response) => {
    if (response.status() >= 500) errors.push(`${response.status()} ${response.url()}`);
});

const open = (path) => page.goto(base + path, { waitUntil: 'networkidle' });
const text = () => page.locator('body').innerText();
const has = async (name, ...expected) => {
    const body = (await text()).replace(/\s+/g, ' ');
    const missing = expected.filter((each) => !body.includes(each));
    check(name, missing.length === 0, `missing ${missing.join(', ')} at ${page.url()}`);
};
const shot = async (name) => shots && page.screenshot({ path: `${shots}/${name}.png`, fullPage: true });
const submit = async (action) => {
    await Promise.all([page.waitForEvent('framenavigated'), action()]);
    await page.waitForLoadState('networkidle');
};
const emails = async () => {
    const mail = await context.newPage();
    await mail.goto(`${base}/pretend/mail`);
    const subjects = await mail.locator('.subject').allInnerTexts();
    const body = await mail.locator('body').innerText();
    if (shots) await mail.screenshot({ path: `${shots}/emails.png`, fullPage: true });
    await mail.close();
    return { subjects, body };
};
const fillAddress = async (type, line) => {
    await page.fill(`#line_1-${type}`, line);
    await page.fill(`#town-${type}`, 'Banff');
    await page.fill(`#postcode-${type}`, 'AB45 1AA');
};

// The product
await open('/product');
await has('listings show prices', 'From £10.00', '£12.50');
await open('/product/gloves');
await has('something sold out says so', 'Sold out');
await open('/product/hat');
await has('the least it can cost is shown', 'From £10.00');
const choices = page.locator('.product-option');
check('each kind of option is asked for', (await choices.count()) === 2);
check('an option that has sold out cannot be chosen', await page.locator('option', { hasText: 'Blue' }).isDisabled());
await page.getByLabel('Size').selectOption({ label: 'Large (+£2.00)' });
await page.getByLabel('Colour').selectOption({ label: 'Red (+£1.50)' });
check('the price follows what is chosen', (await page.locator('.product-price').innerText()) === '£13.50', await page.locator('.product-price').innerText());
await shot('1-product');

// Stock for each combination
await open('/product/jumper');
check('nothing is ruled out to begin with', (await page.locator('.product-option option:disabled').count()) === 0);
await page.getByLabel('Size').selectOption({ label: 'Large' });
check('a colour with no large ones is ruled out', await page.locator('option', { hasText: 'Grey' }).isDisabled() && !(await page.locator('option', { hasText: 'Green' }).isDisabled()));
await page.getByLabel('Size').selectOption('');
check('and comes back when the size is cleared', (await page.locator('.product-option option:disabled').count()) === 0 && (await page.locator('option', { hasText: 'Grey' }).innerText()) === 'Grey');
await open('/product/hat');
await page.getByLabel('Size').selectOption({ label: 'Large (+£2.00)' });
await page.getByLabel('Colour').selectOption({ label: 'Red (+£1.50)' });

// Another currency
await submit(() => page.locator('#menu-currency').selectOption('JPY'));
await page.getByLabel('Size').selectOption({ index: 1 });
await page.getByLabel('Colour').selectOption({ label: 'Red (+¥285)' });
const shown = await page.locator('.product-price').innerText();
await submit(() => page.getByRole('button', { name: 'Add to basket' }).click());
await has('the basket charges what the page showed in a currency without pence', `${shown} each`);
await submit(() => page.locator('#menu-currency').selectOption('EUR'));
await has('changing currency comes back to the basket', 'My Basket', '€16.20 each', 'Size: Large', 'Colour: Red');

// The basket
await page.getByLabel(/Quantity of Hat/).fill('2');
await submit(() => page.getByRole('button', { name: 'Update' }).click());
await has('the quantity can be changed', '€32.40');
await page.getByLabel('Voucher code').fill('sale');
await submit(() => page.getByRole('button', { name: 'Add voucher' }).click());
await has('a voucher takes money off', 'Voucher SALE, 10% off', '-€3.24', '€29.16');
await page.getByLabel(/Quantity of Hat/).fill('50');
await submit(() => page.getByRole('button', { name: 'Update' }).click());
await page.waitForSelector('.pnotify, [class*=pnotify]');
await has('too many is explained', 'There are only 5 of Hat');
await shot('2-basket');

// The checkout
await submit(() => page.getByRole('link', { name: 'Checkout' }).click());
await has('the checkout starts with the first way of delivering', '€4.74', '€33.90');
await page.getByLabel(/Courier/).check();
check('the total follows the delivery', (await page.locator('.order-total').innerText()) === '€39.96', await page.locator('.order-total').innerText());
check('only delivery to the chosen country is offered', !(await page.getByLabel(/Airmail/).isVisible()));
await page.locator('#country-billing').selectOption('IE');
check('another country has its own delivery, and total', (await page.getByLabel(/Airmail/).isChecked()) && !(await page.getByLabel(/Courier/).isVisible()) && (await page.locator('.order-total').innerText()) === '€43.56', await page.locator('.order-total').innerText());
await page.locator('#country-billing').selectOption('GB');
await page.getByLabel(/Courier/).check();
await page.fill('#checkout-name', 'Sam Buyer');
await page.fill('#checkout-email', 'sam@example.invalid');
await fillAddress('billing', '1 High Street');
check('the delivery address starts hidden', !(await page.locator('#line_1-delivery').isVisible()));
await page.locator('#use-address-billing').uncheck();
check('another delivery address can be given', await page.locator('#line_1-delivery').isVisible());
await submit(() => page.getByRole('button', { name: 'Place order and pay' }).click());
await has('a missing address is explained, and nothing is forgotten', 'The delivery address field is required.');
check('what was typed is still there', (await page.inputValue('#line_1-billing')) === '1 High Street' && await page.getByLabel(/Courier/).isChecked());
await fillAddress('delivery', '2 Low Road');
await shot('3-checkout');
await submit(() => page.getByRole('button', { name: 'Place order and pay' }).click());

// Paying
await has('Stripe is given the order', 'Pretend Stripe', '2 x Hat (Colour: Red, Size: Large), 1620 eur', '1 x Courier, 1080 eur');
await submit(() => page.click('#cancel'));
await page.waitForSelector('.basket-item');
await has('giving up keeps the basket', 'Hat', '€29.16');
await open('/checkout');
await page.fill('#checkout-name', 'Sam Buyer');
await page.fill('#checkout-email', 'sam@example.invalid');
await fillAddress('billing', '1 High Street');
await submit(() => page.getByRole('button', { name: 'Place order and pay' }).click());
await submit(() => page.click('#pay'));
await has('the order is confirmed', 'Paid', 'Thank you for your order', 'Hat (Colour: Red, Size: Large)', '€33.90', '1 High Street');
check('the basket is empty again', (await page.locator('.basket-count').innerText()) === '0');
await shot('4-order');
const reference = (await page.locator('h1').innerText()).replace('Order ', '');
let mail = await emails();
check('the customer and administrator are emailed', mail.subjects.join() === [`Your Order ${reference}`, 'You Have a New Order'].join(), mail.subjects.join());
check('the emails have the details', ['Hat (Colour: Red, Size: Large)', '€33.90', '1 High Street', 'Sam Buyer'].every((each) => mail.body.includes(each)));

// Looking after it
await open('/login');
await page.fill('input[name=email]', 'admin@example.invalid');
await page.fill('input[name=password]', 'correct-password');
await submit(() => page.locator('form.auth, form').filter({ has: page.locator('input[name=password]') }).locator('[type=submit]').first().click());
await open('/admin/order');
await submit(() => page.getByRole('link', { name: reference }).first().click());
await has('an administrator sees the order', 'EUR, at 1.2 to the GBP', '€33.90', 'sam@example.invalid');
await shot('5-admin');
const confirm = async (action) => {
    await action();
    await Promise.all([page.waitForEvent('framenavigated'), page.locator('.pnotify-confirm button, .pnotify-action-button, [class*=pnotify] button').filter({ hasText: /ok/i }).first().click()]);
    await page.waitForLoadState('networkidle');
};
await confirm(() => page.getByRole('link', { name: 'Mark as Shipped' }).click());
await has('it can be marked as shipped', 'Shipped');
await page.locator('input[name=amount]').fill('10');
await submit(() => page.getByRole('button', { name: 'Refund' }).click());
await has('part of it can be refunded', 'Partly refunded', '€10.00 refunded');
mail = await emails();
check('both are emailed', mail.subjects.slice(2).join() === [`Your Order ${reference} Is on Its Way`, `A Refund for Your Order ${reference}`].join(), mail.subjects.join());

// A second order, paid for by something slow
await open('/product/scarf');
await submit(() => page.getByRole('button', { name: 'Add to basket' }).click());
await open('/checkout');
await fillAddress('billing', '3 Side Street');
await submit(() => page.getByRole('button', { name: 'Place order and pay' }).click());
await submit(() => page.click('#slow'));
await has('a slow payment is explained', 'Processing payment', 'your payment is on its way');
check('and emailed', (await emails()).subjects.at(-1).startsWith('We Have Your Order'));
await open('/order');
await has('a user can find their orders', 'Processing payment', '€19.74');

// How it is all going
await open('/admin/commerce');
await has('the sales page adds it up', 'Checkouts finished', 'Best sellers', 'Most popular', 'Lowest stock', 'Sales by currency');
check('there is a column for each day', (await page.locator('.chart-columns').first().locator('.chart-column').count()) === 30);
await page.locator('.chart-column').nth(29).hover();
await has('pointing at a day says what it was', 'order');
check('only one day is described at a time', (await page.locator('.chart-tip').count()) === 1);
await page.mouse.move(0, 0);
await page.locator('.chart-columns').first().focus();
await page.keyboard.press('ArrowRight');
check('so do the arrow keys', (await page.locator('.chart-tip').count()) === 1);
const bars = await page.locator('.chart-bars').first().locator('.chart-bar').evaluateAll((all) => all.map((bar) => ({ value: parseInt(bar.querySelector('strong').innerText), width: bar.querySelector('.chart-bar-track span').getBoundingClientRect().width })));
check('each bar is as long as its value says', bars.every((bar) => Math.abs(bar.width / bars[0].width - bar.value / bars[0].value) < 0.02), JSON.stringify(bars));
await page.getByRole('link', { name: 'Last 13 weeks' }).click();
await page.waitForURL(/13-weeks/);
check('it can go further back', (await page.locator('.chart-columns').first().locator('.chart-column').count()) === 13);
await page.locator('.chart-column').nth(10).hover();
await shot('8-sales');
await page.locator('.chart-bar a').first().click();
await page.waitForSelector('.modal.show input[name=name]');
check('what is running out opens its product', true);

// The records behind it
for (const path of ['/admin/currency', '/admin/voucher', '/admin/shop', '/admin/vat-rate', '/admin/payment', '/admin/product']) {
    await open(path);
    check(`${path} loads`, (await page.locator('table').count()) > 0);
}

await open('/admin/currency');
await page.getByRole('cell', { name: 'Euro' }).click();
await page.locator('.modal.show input[name=exchange_rate]').fill('1.25');
await page.locator('.modal.show [type=submit]').click();
await page.waitForFunction(() => [...document.querySelectorAll('.currency-list td')].some((cell) => cell.innerText.trim() === '1.25'));
await open('/product/scarf');
await has('a new rate changes prices', '€15.63');

await open('/admin/product');
await page.getByRole('cell', { name: 'Jumper' }).first().click();
await page.locator('.modal.show #product-option-tab').click();
check('the product form lists every combination', (await page.locator('.modal.show #product-combinations input[type=number]').count()) === 4);
await page.locator('.modal.show').getByLabel('Grey, Large').fill('4');
if (shots) await page.locator('.modal.show .product-combination-container').screenshot({ path: `${shots}/7-combinations.png` });
await Promise.all([page.waitForResponse((response) => response.url().includes('/admin/product/') && response.request().method() === 'POST'), page.locator('.modal.show [type=submit]').click()]);
await open('/product/jumper');
await page.getByLabel('Size').selectOption({ label: 'Large' });
check('one given stock can then be chosen', !(await page.locator('option', { hasText: 'Grey' }).isDisabled()));

// The admin area's own behaviour
await open('/admin/order');
const background = (selector) => page.locator(selector).evaluate((element) => getComputedStyle(element).backgroundColor);
const theme = () => page.evaluate(() => document.documentElement.getAttribute('data-bs-theme'));
for (const expected of ['light', 'dark']) {
    check(`the ${expected} theme is used`, (await theme()) === expected, await theme());
    for (const selector of ['.admin-bar', '.admin-pages']) {
        const colour = await background(selector);
        check(`${selector} has a background in the ${expected} theme`, !/rgba\(.*, 0\)|transparent/.test(colour), colour);
    }
    await page.locator('.theme-toggle').click();
}
await page.locator('.theme-toggle').click();
await open('/admin/user');
check('the theme that was chosen is kept', (await theme()) === 'dark');
await page.locator('.theme-toggle').click();
await open('/admin/product');
await page.locator('tbody tr', { hasText: 'Scarf' }).first().click();
await page.waitForSelector('.modal.show .form-sections');
await page.waitForTimeout(500);
check('a form opens below the navigation', await page.evaluate(() => document.querySelector('.modal.show .modal-header').getBoundingClientRect().top >= document.querySelector('.admin-header').getBoundingClientRect().bottom - 1));
check('every part of it is on one page', (await page.locator('.modal.show .tab-pane:visible').count()) === 7);
await page.locator('.modal.show .nav-tabs').getByText('Images').click();
await page.waitForTimeout(900);
check('its links lead to each part', await page.locator('.modal.show #product-images').evaluate((part) => { const box = part.getBoundingClientRect(); return box.top < innerHeight && box.bottom > 0; }));
await page.locator('.modal.show input[name=name]').click();
await page.locator('.modal.show input[name=name]').fill('Scarf changed');
await page.locator('.modal.show input[name=name]').blur();
let warned = false;
page.once('dialog', async (dialog) => { warned = dialog.type() === 'beforeunload'; await dialog.dismiss(); });
await page.locator('.admin-pages').getByText('Orders').click({ noWaitAfter: true });
await page.waitForTimeout(700);
check('leaving a form that has been changed asks first', warned && page.url().endsWith('/admin/product'), page.url());
page.once('dialog', (dialog) => dialog.accept());
await open('/admin/order');

// On a telephone
await open('/product/scarf');
await page.setViewportSize({ width: 375, height: 800 });
await submit(() => page.getByRole('button', { name: 'Add to basket' }).click());
for (const path of ['/product', '/product/hat', '/basket', '/checkout', '/order']) {
    await open(path);
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
    check(`${path} fits a telephone`, overflow <= 0, `${overflow}px too wide`);
}
for (const path of ['/admin', '/admin/commerce', '/admin/order', '/admin/user', '/admin/product', '/admin/post/full', '/admin/setting']) {
    await open(path);
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
    check(`${path} fits a telephone`, overflow <= 0, `${overflow}px too wide`);
}
check('the areas are along the bottom', await page.locator('.admin-areas').evaluate((areas) => Math.round(areas.getBoundingClientRect().bottom) === innerHeight));
await submit(() => page.locator('.admin-areas').getByText('Shop').click());
await has('and lead to their pages', 'Sales');
await open('/admin/order');
check('each cell has its heading beside it', (await page.locator('tbody td').first().getAttribute('data-label')) === 'Date');
await open('/admin/product');
await page.locator('tbody tr', { hasText: 'Scarf' }).first().click();
await page.waitForSelector('.modal.show .form-sections');
await page.waitForTimeout(500);
check('a form can be saved above the areas', await page.locator('.modal.show .modal-footer [type=submit]').evaluate((button) => { const box = button.getBoundingClientRect(); return document.elementFromPoint(box.left + box.width / 2, box.top + box.height / 2) === button; }));
await open('/admin/commerce');
await shot('9-sales-telephone');
await open('/basket');
await shot('6-telephone');

check('nothing went wrong on any page', errors.length === 0, errors.join('; ').slice(0, 600));

await browser.close();

if (failures.length) {
    console.log(`\n${failures.length} failed`);
    process.exit(1);
}

console.log('\nAll passed');
