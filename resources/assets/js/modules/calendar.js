import dayjs from 'dayjs';
import { Calendar } from 'fullcalendar';
import themePlugin from 'fullcalendar/themes/classic';
import dayGridPlugin from 'fullcalendar/daygrid';
import timeGridPlugin from 'fullcalendar/timegrid';
import listPlugin from 'fullcalendar/list';
import googleCalendarPlugin from '@fullcalendar/google-calendar';

// FullCalendar 7 does not add its own styles, and these only load with this script
import 'fullcalendar/skeleton.css';
import 'fullcalendar/themes/classic/theme.css';
import 'fullcalendar/themes/classic/palette.css';

// Kept for sites' own inline calendar scripts
window.dayjs = window.dayjs || dayjs;
window.Calendar = Calendar;
window.classicThemePlugin = themePlugin;
window.dayGridPlugin = dayGridPlugin;
window.timeGridPlugin = timeGridPlugin;
window.listPlugin = listPlugin;
window.googleCalendarPlugin = googleCalendarPlugin;

// Below this width a week of columns is unreadable, so calendars show a list instead
const narrow = window.matchMedia('(max-width: 767.98px)');

const toolbars = {
    narrow: { start: 'prev,next', center: 'title', end: 'today' },
    wide: { start: 'prev,next today', center: 'title', end: 'dayGridMonth,timeGridWeek,listMonth' },
};

/**
 * A Google event's details, shown in a popover rather than leaving for Google's page
 */
function googleEventClick(showTitle) {
    return function(info) {
        info.jsEvent.preventDefault();

        // In the calendar's own zone; all-day events show their dates rather than midnight to midnight
        const times = info.event.formatRange(info.event.allDay
            ? { day: 'numeric', month: 'long', year: 'numeric' }
            : { hour: '2-digit', minute: '2-digit', hour12: false });

        window.bootstrap?.Popover.getOrCreateInstance(info.el, {
            content: showTitle ? info.event.title + '\n' + times : times,
            placement: 'top',
            trigger: 'focus',
        }).show();
    };
}

/**
 * Draw one calendar from the options NINA's embed partial puts in data-nina-calendar
 */
export function mount(element) {
    if(element.ninaCalendar) {
        return element.ninaCalendar;
    }

    const options = JSON.parse(element.dataset.ninaCalendar);
    const google = options.google;
    const view = () => narrow.matches ? 'listWeek' : options.initialView;

    const calendar = new Calendar(element, {
        plugins: [themePlugin, dayGridPlugin, timeGridPlugin, listPlugin, ...(google ? [googleCalendarPlugin] : [])],
        initialView: view(),
        // The site's own zone, as appointments' pages and bookings use, wherever the visitor is
        timeZone: options.timeZone ?? 'local',
        headerToolbar: narrow.matches ? toolbars.narrow : toolbars.wide,
        height: 'auto',
        ...(google ? {
            googleCalendarApiKey: google.apiKey,
            events: { googleCalendarId: google.calendarId, className: 'gcal-event' + (google.showTitle ? '' : ' no-title') },
            eventClick: googleEventClick(google.showTitle),
        } : {
            events: options.events,
        }),
    });

    narrow.addEventListener('change', () => {
        calendar.setOption('headerToolbar', narrow.matches ? toolbars.narrow : toolbars.wide);
        calendar.changeView(view());
    });

    calendar.render();

    element.ninaCalendar = calendar;

    return calendar;
}

/**
 * Draw every calendar inside an element
 */
export function mountAll(root = document) {
    return [...(root.matches?.('[data-nina-calendar]') ? [root] : []), ...root.querySelectorAll('[data-nina-calendar]')].map(mount);
}
