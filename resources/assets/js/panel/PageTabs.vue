<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ tabs: { type: Array, default: () => [] } });
</script>

<template>
    <nav v-if="tabs.length" class="page-tabs" aria-label="About the same thing">
        <Link v-for="tab in tabs" :key="tab.url" :href="tab.url" :class="{ active: tab.active }" :aria-current="tab.active ? 'page' : null">{{ tab.name }}</Link>
    </nav>
</template>
