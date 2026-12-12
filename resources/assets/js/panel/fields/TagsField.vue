<script setup>
import { ref } from 'vue';

const props = defineProps({ field: { type: Object, required: true }, labelledBy: { type: String, required: true } });
const value = defineModel({ type: Array, required: true });
const typed = ref('');

function add() {
    const tags = (props.field.whole ? [typed.value] : typed.value.split(',')).map((tag) => tag.trim()).filter((tag) => tag && !value.value.includes(tag));

    if (tags.length) value.value = [...value.value, ...new Set(tags)];
    typed.value = '';
}

function undo() {
    if (!typed.value) value.value = value.value.slice(0, -1);
}
</script>

<template>
    <div class="tags" role="group" :aria-labelledby="labelledBy">
        <span v-for="tag in value" :key="tag" class="tag">{{ tag }}<button type="button" :aria-label="`Remove ${tag}`" @click="value = value.filter((one) => one !== tag)"><i class="fas fa-xmark" aria-hidden="true"></i></button></span>
        <input v-model="typed" type="text" :placeholder="value.length ? 'Add another' : `Type a ${field.noun ?? 'tag'} and press Enter`" :aria-label="`Add a ${field.noun ?? 'tag'}`" @keydown.enter.prevent="add" @keydown="$event.key === ',' && !field.whole && ($event.preventDefault(), add())" @keydown.delete="undo" @blur="add">
    </div>
</template>
