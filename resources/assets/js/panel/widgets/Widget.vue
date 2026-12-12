<script setup>
import { computed } from 'vue';
import ColumnChart from '../charts/ColumnChart.vue';
import RankedBars from '../charts/RankedBars.vue';
import TrendChart from '../charts/TrendChart.vue';
import AttentionWidget from './AttentionWidget.vue';
import FigureWidget from './FigureWidget.vue';
import TableWidget from './TableWidget.vue';

/** Draws a widget from what MrJohnMain\Nina\Library\Dashboard says about it */
const props = defineProps({ widget: { type: Object, required: true } });

const COMPONENTS = { attention: AttentionWidget, figure: FigureWidget, trend: TrendChart, bars: RankedBars, columns: ColumnChart, table: TableWidget };

const shown = computed(() => {
    const { name, type, data } = props.widget;

    const more = { note: data?.note ?? undefined, empty: data?.empty || undefined };

    return {
        attention: () => ({ name, items: data }),
        bars: () => ({ name, rows: data.rows, ...more }),
        columns: () => ({ name, prefix: data.prefix, marks: data.rows }),
    }[type]?.() ?? { name, ...data };
});
</script>

<template>
    <section v-if="!widget.data" class="card chart-card" :aria-label="widget.name" :aria-busy="widget.data === undefined">
        <header><h2>{{ widget.name }}</h2></header>
        <p class="quiet">{{ widget.data === undefined ? 'Loading…' : 'This could not be shown. A developer can find out why in the site\'s log.' }}</p>
    </section>
    <component :is="COMPONENTS[widget.type]" v-else v-bind="shown" />
</template>
