/** The navigation on admin pages that a site has made with Blade views, and any of NINA's charts on them */
import { createApp } from 'vue';
import './shell.css';
import './charts.css';
import ColumnChart from './charts/ColumnChart.vue';
import RankedBars from './charts/RankedBars.vue';
import Shell from './Shell.vue';

const CHARTS = { bars: RankedBars, columns: ColumnChart };
const element = document.getElementById('admin-shell');

if (element) {
    createApp(Shell, { shell: JSON.parse(element.dataset.shell) }).mount(element);
}

document.querySelectorAll('[data-admin-chart]').forEach((chart) => {
    const { type, ...props } = JSON.parse(chart.dataset.adminChart);

    createApp(CHARTS[type], props).mount(chart);
});
