<script setup>
import { computed, ref } from 'vue';

const SEARCHED_FROM = 8;

const props = defineProps({ field: { type: Object, required: true }, labelledBy: { type: String, required: true } });
const value = defineModel({ type: Array, required: true });
const term = ref('');

const options = computed(() => props.field.options.filter((option) => option.label.toLowerCase().includes(term.value.trim().toLowerCase())));
</script>

<template>
    <div role="group" :aria-labelledby="labelledBy">
        <p v-if="!field.options.length" class="field-help">There are none yet.</p>
        <input v-if="field.options.length > SEARCHED_FROM" v-model="term" type="search" placeholder="Filter" aria-label="Filter">
        <div class="choices">
            <label v-for="option in options" :key="option.value">
                <input v-model="value" type="checkbox" :value="option.value"> {{ option.label }}
            </label>
        </div>
    </div>
</template>
