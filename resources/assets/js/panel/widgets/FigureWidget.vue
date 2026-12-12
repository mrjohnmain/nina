<script setup>
defineProps({ name: { type: String, required: true }, shown: { type: String, required: true }, change: { type: Array, default: null }, note: { type: String, default: null } });

const ARROWS = { up: 'arrow-up', down: 'arrow-down', level: 'minus' };
</script>

<template>
    <section class="card tile" :aria-label="name">
        <h2>{{ name }}</h2>
        <p class="tile-value">{{ shown }}</p>
        <p v-if="note !== null" class="tile-note">{{ note }}</p>
        <p v-else-if="change" class="tile-note" :class="change[0]"><i :class="`fas fa-${ARROWS[change[0]]}`" aria-hidden="true"></i> {{ change[1] }} on the period before</p>
        <p v-else class="tile-note">Nothing before to compare</p>
    </section>
</template>
