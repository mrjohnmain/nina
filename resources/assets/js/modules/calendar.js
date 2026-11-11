import 'core-js/stable';
import dayjs from 'dayjs';
import { Calendar } from 'fullcalendar';
import themePlugin from 'fullcalendar/themes/classic';
import dayGridPlugin from 'fullcalendar/daygrid';
import timeGridPlugin from 'fullcalendar/timegrid';
import listPlugin from 'fullcalendar/list';
import googleCalendarPlugin from '@fullcalendar/google-calendar';

window.dayjs = window.dayjs || dayjs;
window.Calendar = Calendar;
window.classicThemePlugin = themePlugin;
window.dayGridPlugin = dayGridPlugin;
window.timeGridPlugin = timeGridPlugin;
window.listPlugin = listPlugin;
window.googleCalendarPlugin = googleCalendarPlugin;
