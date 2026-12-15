/*
 * NINA's opening hours widget: whether the site's place is open now, in the site's own time zone,
 * from the week the server read out of its opening hours.
 *
 * The functions before mount() change nothing they are given, so they can be tested alone.
 */

const DAY = 1440;
const WEEKDAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

/**
 * The day, Monday as 0, and minutes after midnight, of a moment in a time zone
 */
export function localTime(date, timeZone) {
    const parts = Object.fromEntries(new Intl.DateTimeFormat('en-GB', { timeZone, weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' })
        .formatToParts(date).map((part) => [part.type, part.value]));

    return { day: WEEKDAYS.indexOf(parts.weekday), minutes: Number(parts.hour) * 60 + Number(parts.minute) };
}

/**
 * Whether it is open, and when that next changes
 * @param {array} week Seven days, Monday first, each a list of [opens, closes] minutes; closing after midnight is past 1440
 * @param {object} now From localTime()
 * @return {object} { open, closes } in minutes from today's midnight, or null for never; or { open, opens: { day, minutes } };
 * or null if it never opens
 */
export function status(week, { day, minutes }) {
    // Every range from yesterday to a week today, in minutes from today's midnight, so that ranges run on across days
    const ranges = [];

    for(let offset = -1; offset <= 7; offset++) {
        week[(day + offset + 7) % 7].forEach(([opens, closes]) => ranges.push([opens + offset * DAY, closes + offset * DAY]));
    }

    ranges.sort((a, b) => a[0] - b[0]);

    const running = ranges.find(([opens, closes]) => opens <= minutes && minutes < closes);

    if(running) {
        let closes = running[1];
        let next;

        // A range that starts by the time another closes carries on from it, such as 9 to 5 and 5 to 10
        while((next = ranges.find(([opens, until]) => opens <= closes && until > closes))) {
            closes = next[1];
        }

        return { open: true, closes: closes - minutes >= 7 * DAY ? null : closes };
    }

    const next = ranges.find(([opens]) => opens > minutes);

    return next ? { open: false, opens: { day: Math.floor(next[0] / DAY), minutes: next[0] % DAY } } : null;
}

/** Minutes after midnight as 09:30, wrapping past midnight */
export const clockTime = (minutes) => String(Math.floor((minutes % DAY) / 60)).padStart(2, '0') + ':' + String(minutes % 60).padStart(2, '0');

/**
 * Words for a status, from the labels in the widget's data attributes
 */
export function describe(state, labels, today) {
    if(!state) {
        return labels.closed;
    }

    if(state.open) {
        if(state.closes === null) {
            return labels.openAlways;
        }

        return state.closes === DAY
            ? labels.openUntilMidnight
            : labels.openUntil.replace(':time', clockTime(state.closes));
    }

    const when = state.opens.day === 0 ? labels.today : state.opens.day === 1 ? labels.tomorrow : labels.days.split(',')[(today + state.opens.day) % 7];

    return labels.closedUntil.replace(':time', clockTime(state.opens.minutes)).replace(':day', when);
}

/**
 * Bring the status line drawn by NINA's widget/opening-hours view to life
 */
export function mount(element, { clock = () => new Date() } = {}) {
    if(element.ninaHours) {
        return element.ninaHours;
    }

    const week = JSON.parse(element.dataset.ninaHours);
    const line = element.querySelector('[data-hours-status]');

    function update() {
        const now = localTime(clock(), element.dataset.timeZone);
        const state = status(week, now);

        line.textContent = describe(state, element.dataset, now.day);
        line.classList.toggle('open', Boolean(state?.open));
        line.hidden = false;
    }

    update();

    const interval = setInterval(update, 30 * 1000);

    element.ninaHours = { stop: () => clearInterval(interval) };

    return element.ninaHours;
}

export function mountAll(root = document) {
    return [...(root.matches?.('[data-nina-hours]') ? [root] : []), ...root.querySelectorAll('[data-nina-hours]')].map((element) => mount(element));
}
