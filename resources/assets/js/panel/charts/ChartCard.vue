<script setup>
import { ref } from 'vue';

defineProps({ name: { type: String, required: true }, headings: { type: Array, required: true }, rows: { type: Array, required: true }, empty: { type: String, default: 'Nothing to show.' } });
const asTable = ref(false);
</script>

<template>
    <section class="card chart-card" :aria-label="name">
        <header>
            <h2>{{ name }}</h2>
            <button v-if="rows.length" type="button" class="icon-button" :aria-pressed="asTable" :aria-label="`Show ${name} as a table`" title="Show as a table" @click="asTable = !asTable"><i class="fas fa-table" aria-hidden="true"></i></button>
        </header>
        <p v-if="!rows.length" class="quiet">{{ empty }}</p>
        <div v-else-if="asTable" class="chart-table">
            <table>
                <thead><tr><th v-for="heading in headings" :key="heading" scope="col">{{ heading }}</th></tr></thead>
                <tbody><tr v-for="(row, index) in rows" :key="index"><td v-for="(cell, column) in row" :key="column">{{ cell }}</td></tr></tbody>
            </table>
        </div>
        <slot v-else />
    </section>
</template>
