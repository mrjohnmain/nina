/*
 * NINA's dice widget: any number of D4, D6, D8, D10, D12, D20 and D100, thrown across the page together.
 * A D100 is rolled as real percentile dice are: a D10 marked in tens and another in units, read together,
 * with 00 and 0 making 100. Rolls use the browser's cryptographic random numbers, without the bias of taking
 * a remainder.
 *
 * The functions before mount() change nothing they are given, so they can be tested alone.
 */

import { logUse } from './usage.js';

export const SIDES = [4, 6, 8, 10, 12, 20, 100];

/** The most of one kind of die in a roll, so a roll stays readable */
export const MOST_OF_ONE = 20;

const THROW = 1150;
const STAGGER = 70;
const FLICKER = 70;
const HISTORY = 10;

/**
 * A whole number from 0 up to, but not including, a limit, equally likely whatever the limit
 * @param {number} limit Up to 2^32
 * @param {function} fill Fills a Uint32Array with random numbers, such as crypto.getRandomValues
 */
export function randomBelow(limit, fill = (array) => crypto.getRandomValues(array)) {
    const range = 2 ** 32;
    // Numbers from here up would make the lowest results a little more likely, so are thrown away
    const usable = range - (range % limit);
    const word = new Uint32Array(1);

    do {
        fill(word);
    } while(word[0] >= usable);

    return word[0] % limit;
}

/**
 * Percentile dice: tens from 00 to 90, units from 0 to 9, read together, with 00 and 0 as 100
 * @return {object} tens, units and value, from 1 to 100
 */
export function percentile(fill) {
    const tens = randomBelow(10, fill) * 10;
    const units = randomBelow(10, fill);

    return { tens, units, value: tens + units || 100 };
}

/** One die, with a D100 as its two percentile dice */
export function rollDie(sides, fill) {
    return sides === 100 ? { sides, ...percentile(fill) } : { sides, value: randomBelow(sides, fill) + 1 };
}

/**
 * How many of each die, keeping only real dice and sensible counts
 * @param {object} counts Such as { 6: 2, 20: 1 }
 */
export function tidy(counts) {
    return Object.fromEntries(SIDES
        .map((sides) => [sides, Math.min(MOST_OF_ONE, Math.max(0, Math.floor(Number(counts[sides]) || 0)))])
        .filter(([, count]) => count > 0));
}

/** One more of a die, up to the most allowed */
export const addDie = (counts, sides) => ({ ...counts, [sides]: Math.min(MOST_OF_ONE, (Number(counts[sides]) || 0) + 1) });

/** Such as "2d6 + 1d20" */
export function describe(counts) {
    return Object.entries(tidy(counts)).map(([sides, count]) => count + 'd' + sides).join(' + ');
}

/**
 * Roll every die asked for
 * @return {object} Each die rolled, in order of size, and their total
 */
export function roll(counts, fill) {
    const dice = Object.entries(tidy(counts)).flatMap(([sides, count]) => Array.from({ length: count }, () => rollDie(Number(sides), fill)));

    return { dice, total: dice.reduce((sum, die) => sum + die.value, 0), description: describe(counts) };
}

/** The total of each kind of die, such as "d6: 3 + 5 = 8" */
export function breakdown(dice) {
    return SIDES
        .map((sides) => dice.filter((die) => die.sides === sides).map((die) => die.value))
        .map((values, index) => values.length ? `d${SIDES[index]}: ${values.join(' + ')}${values.length > 1 ? ' = ' + values.reduce((a, b) => a + b, 0) : ''}` : null)
        .filter(Boolean);
}

/** Whether a die came up at its highest or lowest, for picking it out */
export const isMax = (die) => die.value === die.sides;
export const isMin = (die) => die.value === 1;

/**
 * Counts from dice notation, such as "2d6+1d20" or "d100"
 */
export function parseNotation(notation) {
    const counts = {};

    for(const [, count, sides] of String(notation).toLowerCase().matchAll(/(\d*)\s*d\s*(\d+)/g)) {
        if(SIDES.includes(Number(sides))) {
            counts[sides] = (counts[sides] ?? 0) + (count === '' ? 1 : Number(count));
        }
    }

    return counts;
}

// Drawing the dice

const COLOURS = { 4: '#c62f37', 6: '#2456d8', 8: '#0f8a63', 10: '#7c3aed', 12: '#d1530f', 20: '#0f7f78', 100: '#4b5568' };

/**
 * Each die's outline and the face that looks at you, in a 100 square, with an edge from each corner of that
 * face to the outline. Percentile dice are D10s.
 */
const SHAPES = {
    4: { outline: '50,5 95,88 5,88', face: '50,27 78,80 22,80', text: [50, 66], size: 26 },
    6: { square: true, text: [50, 52], size: 38 },
    8: { outline: '50,3 97,50 50,97 3,50', face: '50,20 80,50 50,80 20,50', text: [50, 52], size: 30 },
    10: { outline: '50,3 96,41 50,97 4,41', face: '50,20 76,44 50,76 24,44', text: [50, 50], size: 27 },
    12: { outline: '50,3 97,37 79,95 21,95 3,37', face: '50,21 79,42 68,77 32,77 21,42', text: [50, 53], size: 28 },
    20: { outline: '50,2 95,26 95,74 50,98 5,74 5,26', face: '50,17 83,73 17,73', text: [50, 58], size: 26 },
};

const points = (list) => list.split(' ').map((point) => point.split(',').map(Number));

/** The outline's corner closest to a face's corner, for the facet edge between them */
const nearest = (outline, [x, y]) => points(outline).sort((a, b) => Math.hypot(a[0] - x, a[1] - y) - Math.hypot(b[0] - x, b[1] - y))[0];

let drawn = 0;

/**
 * A die as a shaded picture of its real shape, with a number on the face that looks at you
 * @param {number} sides Sides, with 100 for one of a pair of percentile dice
 * @param {string|number} label What its face shows
 * @param {object} [state] max or min, to pick out the highest and lowest faces
 * @return {string} SVG markup, made only from numbers and fixed shapes
 */
export function dieSvg(sides, label, { max = false, min = false } = {}) {
    const shape = SHAPES[sides === 100 ? 10 : sides];
    const id = 'nina-die-' + (++drawn);
    const colour = max ? '#f2b705' : COLOURS[sides];
    const ink = max ? '#2a1d00' : '#fff';
    const text = String(label).replace(/[^0-9%]/g, '');
    const size = Math.round(shape.size * (text.length > 2 ? .72 : text.length > 1 ? .9 : 1));

    // A cube has its bevel as an inset square; the rest have a face with an edge to the nearest corner
    const body = shape.square
        ? `<rect x="6" y="6" width="88" height="88" rx="16" fill="url(#${id})" stroke="rgb(0 0 0 / 35%)" stroke-width="2"/>
           <rect x="16" y="16" width="68" height="68" rx="10" fill="rgb(255 255 255 / 14%)" stroke="rgb(255 255 255 / 25%)" stroke-width="1.5"/>`
        : `<polygon points="${shape.outline}" fill="url(#${id})" stroke="rgb(0 0 0 / 35%)" stroke-width="2" stroke-linejoin="round"/>
           ${points(shape.face).map((corner) => {
               const [x, y] = nearest(shape.outline, corner);

               return `<line x1="${corner[0]}" y1="${corner[1]}" x2="${x}" y2="${y}" stroke="rgb(0 0 0 / 22%)" stroke-width="1.5"/>`;
           }).join('')}
           <polygon points="${shape.face}" fill="rgb(255 255 255 / 16%)" stroke="rgb(255 255 255 / 30%)" stroke-width="1.5" stroke-linejoin="round"/>`;

    return `<svg class="nina-die-svg" viewBox="0 0 100 100" aria-hidden="true" focusable="false">
        <defs><linearGradient id="${id}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="${colour}" stop-opacity=".72"/><stop offset=".45" stop-color="${colour}"/><stop offset="1" stop-color="${colour}" stop-opacity=".9"/>
        </linearGradient></defs>
        ${body}
        <path d="M18 16 Q32 8 46 10" stroke="rgb(255 255 255 / 45%)" stroke-width="3" fill="none" stroke-linecap="round"/>
        <text x="${shape.text[0]}" y="${shape.text[1]}" text-anchor="middle" dominant-baseline="central" font-size="${size}" font-weight="800" fill="${ink}"${min ? ' opacity=".7"' : ''} font-family="system-ui, sans-serif">${text}</text>
    </svg>`;
}

/** What each die shows: a D100 as its two percentile dice, tens and units */
export function faces(die) {
    return die.sides === 100
        ? [{ sides: 100, label: String(die.tens).padStart(2, '0') }, { sides: 100, label: String(die.units) }]
        : [{ sides: die.sides, label: String(die.value) }];
}

/** A random face, for a die tumbling */
const tumbling = (sides) => sides === 100 ? String(Math.floor(Math.random() * 10) * 10).padStart(2, '0') : String(Math.floor(Math.random() * sides) + 1);

/**
 * Bring the dice widget drawn by NINA's widget/dice view to life
 */
export function mount(element, { fill, reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches } = {}) {
    if(element.ninaDice) {
        return element.ninaDice;
    }

    let counts = {};
    let rolling = false;
    const landed = element.querySelector('[data-dice-tray]');
    const total = element.querySelector('[data-dice-total]');
    const totalBox = element.querySelector('[data-dice-total-box]');
    const detail = element.querySelector('[data-dice-breakdown]');
    const history = element.querySelector('[data-dice-history]');
    const rollButton = element.querySelector('[data-dice-roll]');
    const clearButton = element.querySelector('[data-dice-clear]');
    const summary = element.querySelector('[data-dice-summary]');
    const announce = element.querySelector('[data-dice-announce]');

    // The dice to choose from
    element.querySelectorAll('[data-dice-add]').forEach((button) => {
        button.querySelector('[data-die-picture]').innerHTML = dieSvg(Number(button.dataset.diceAdd), button.dataset.diceAdd === '100' ? '%' : button.dataset.diceAdd);
    });

    function drawChoice() {
        const description = describe(counts);

        element.querySelectorAll('[data-dice-add]').forEach((button) => {
            const count = counts[button.dataset.diceAdd] ?? 0;
            const badge = button.querySelector('[data-dice-count]');

            badge.textContent = count;
            badge.hidden = count === 0;
            button.classList.toggle('chosen', count > 0);
            button.disabled = rolling || count >= MOST_OF_ONE;
        });

        summary.textContent = description || element.dataset.noneLabel;
        rollButton.disabled = rolling || !description;
        rollButton.setAttribute('aria-label', element.dataset.rollLabel + (description ? ' ' + description : ''));
        rollButton.title = rollButton.getAttribute('aria-label');

        if(clearButton) {
            clearButton.disabled = rolling || !description;
        }
    }

    // Each die where it lands, with a percentile pair together
    function landing(result) {
        return result.dice.map((die) => {
            const group = document.createElement('span');

            group.className = 'nina-dice-landed-die' + (die.sides === 100 ? ' pair' : '');
            group.dataset.sides = die.sides;
            group.title = 'D' + die.sides + ': ' + die.value;
            group.innerHTML = faces(die).map((face) => `<span class="nina-die">${dieSvg(face.sides, face.label, { max: isMax(die), min: isMin(die) })}</span>`).join('');

            return group;
        });
    }

    function settle(result) {
        landed.querySelectorAll('.nina-dice-landed-die').forEach((group) => {
            group.style.visibility = '';
        });

        total.textContent = result.total;
        detail.textContent = breakdown(result.dice).join(', ');
        announce.textContent = result.description + ': ' + result.total + '. ' + breakdown(result.dice).join(', ');
        totalBox.classList.add('has-total');

        if(!reducedMotion) {
            totalBox.animate([{ transform: 'scale(.6)', opacity: 0 }, { transform: 'scale(1.12)', opacity: 1, offset: .6 }, { transform: 'none' }], { duration: 420, easing: 'ease-out' });
        }

        const line = document.createElement('li');

        line.textContent = result.description + ' = ' + result.total;
        history.prepend(line);

        while(history.children.length > HISTORY) {
            history.lastElementChild.remove();
        }

        rolling = false;
        element.classList.remove('rolling');
        drawChoice();
    }

    /**
     * Throw the dice from the roll button across the page, above everything, tumbling to where they land
     */
    function throwDice(result) {
        const layer = document.createElement('div');
        const from = rollButton.getBoundingClientRect();
        const width = window.innerWidth;
        const height = window.innerHeight;
        const flickers = [];

        layer.className = 'nina-dice-throw';
        layer.setAttribute('aria-hidden', 'true');
        document.body.append(layer);

        const flights = [...landed.querySelectorAll('.nina-die')].map((target, index) => {
            const to = target.getBoundingClientRect();
            const sides = Number(target.closest('[data-sides]').dataset.sides);
            const die = target.cloneNode(true);
            const size = to.width;
            const startX = from.left + from.width / 2 - size / 2;
            const startY = from.top + from.height / 2 - size / 2;
            // Up and across the page, a bounce, then a roll into place
            const peakX = Math.min(width - size, Math.max(0, startX + (Math.random() - .5) * width * .8));
            const peakY = Math.max(0, Math.min(startY, to.top) - height * (.25 + Math.random() * .2));
            const bounceX = (peakX + to.left) / 2 + (Math.random() - .5) * 120;
            const bounceY = to.top - 30 - Math.random() * 40;
            const spin = (Math.random() < .5 ? -1 : 1) * (540 + Math.random() * 360);
            // Tilted enough to look three-dimensional, never so far that a face turns edge-on
            const tilt = 25 + Math.random() * 25;

            die.classList.add('flying');
            die.style.width = die.style.height = size + 'px';
            layer.append(die);

            // Random faces while it tumbles
            flickers.push(setInterval(() => {
                die.innerHTML = dieSvg(sides, tumbling(sides));
            }, FLICKER));

            return die.animate([
                { transform: `translate(${startX}px, ${startY}px) rotate(0deg) rotateX(0deg) scale(.5)`, opacity: 0, filter: 'drop-shadow(0 2px 2px rgb(0 0 0 / 30%))' },
                { transform: `translate(${peakX}px, ${peakY}px) rotate(${spin * .45}deg) rotateX(${tilt}deg) rotateY(${-tilt}deg) scale(1.45)`, opacity: 1, filter: 'drop-shadow(0 28px 18px rgb(0 0 0 / 30%))', offset: .38 },
                { transform: `translate(${bounceX}px, ${bounceY}px) rotate(${spin * .8}deg) rotateX(${-tilt / 2}deg) rotateY(${tilt / 2}deg) scale(1.1)`, opacity: 1, filter: 'drop-shadow(0 10px 8px rgb(0 0 0 / 30%))', offset: .72 },
                { transform: `translate(${to.left}px, ${to.top}px) rotate(${spin}deg) rotateX(0deg) rotateY(0deg) scale(1)`, opacity: 1, filter: 'drop-shadow(0 3px 3px rgb(0 0 0 / 30%))' },
            ], { duration: THROW, delay: index * STAGGER, easing: 'cubic-bezier(.25, .7, .3, 1)', fill: 'both' }).finished;
        });

        Promise.all(flights).catch(() => {}).then(() => {
            flickers.forEach(clearInterval);
            layer.remove();
            settle(result);
        });
    }

    function rollAll() {
        if(rolling || !describe(counts)) {
            return;
        }

        const result = roll(counts, fill);

        logUse(element, 'dice', 'roll', element.dataset.ninaDice);
        rolling = true;
        element.classList.add('rolling');
        drawChoice();
        total.textContent = '…';
        detail.textContent = '';
        totalBox.classList.remove('has-total');
        landed.replaceChildren(...landing(result));

        if(reducedMotion) {
            settle(result);
            return;
        }

        // Where they land is laid out first, out of sight, for the throw to aim at
        landed.querySelectorAll('.nina-dice-landed-die').forEach((group) => { group.style.visibility = 'hidden'; });
        throwDice(result);
    }

    element.addEventListener('click', (event) => {
        const add = event.target.closest('[data-dice-add]');

        if(add && !rolling) {
            counts = addDie(counts, add.dataset.diceAdd);
            drawChoice();
        }

        if(event.target.closest('[data-dice-roll]')) {
            rollAll();
        }

        if(event.target.closest('[data-dice-clear]') && !rolling) {
            counts = {};
            landed.replaceChildren();
            total.textContent = '–';
            detail.textContent = '';
            totalBox.classList.remove('has-total');
            drawChoice();
        }
    });

    // Starts with what the widget was given, such as Widget::dice('2d6')
    counts = tidy(parseNotation(element.dataset.ninaDice || ''));
    element.querySelector('[data-dice-needs-script]')?.remove();
    element.querySelector('[data-dice-body]').hidden = false;
    drawChoice();

    element.ninaDice = { get counts() { return counts; }, roll: rollAll };

    return element.ninaDice;
}

export function mountAll(root = document) {
    return [...(root.matches?.('[data-nina-dice]') ? [root] : []), ...root.querySelectorAll('[data-nina-dice]')].map((element) => mount(element));
}
