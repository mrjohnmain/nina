<script setup>
import { nextTick, ref, watch } from 'vue';
import FieldList from './FieldList.vue';
import RepeaterItem from './RepeaterItem.vue';
import { blankItem, keyOf } from './useFields.js';

/** Rows that are saved with a record, such as a product's options */
const props = defineProps({ field: { type: Object, required: true }, labelledBy: { type: String, required: true }, errors: { type: Object, default: () => ({}) } });
const emit = defineEmits(['uploading']);
const value = defineModel({ type: Object, required: true });

const open = ref(new Set());
// Kept once they have been opened, as their uploads could still be on their way
const opened = ref(new Set());
watch(open, (now) => now.forEach((id) => opened.value.add(id)), { deep: true });
const list = ref(null);

const errorsOf = (item) => props.field.fields.map((field) => props.errors[`${keyOf(field)}.${item.id}`]).filter(Boolean);

function titleOf(item) {
    const field = props.field.fields.find((one) => keyOf(one) === props.field.titled);
    const named = item.values[props.field.titled];

    return (field.options ? field.options.find((option) => String(option.value) === String(named))?.label : named) || `New ${props.field.noun}`;
}

function toggle(item) {
    open.value.has(item.id) ? open.value.delete(item.id) : open.value.add(item.id);
}

function add() {
    const item = blankItem(props.field);

    value.value = { ...value.value, items: [...value.value.items, item] };
    open.value.add(item.id);
    nextTick(() => list.value.lastElementChild.querySelector('select, input')?.focus());
}

function remove(item) {
    value.value = { items: value.value.items.filter((one) => one.id !== item.id), removed: [...value.value.removed, item.id] };
}
</script>

<template>
    <div role="group" :aria-labelledby="labelledBy">
        <ul ref="list" class="repeater">
            <li v-for="item in value.items" :key="item.id" :class="{ wrong: errorsOf(item).length }">
                <div class="repeater-head">
                    <button type="button" :aria-expanded="open.has(item.id) || errorsOf(item).length > 0" @click="toggle(item)"><i class="fas fa-chevron-right" aria-hidden="true"></i> {{ titleOf(item) }}</button>
                    <button type="button" class="icon-button" :aria-label="`Remove ${titleOf(item)}`" title="Remove" @click="remove(item)"><i class="fas fa-trash" aria-hidden="true"></i></button>
                </div>
                <RepeaterItem v-if="opened.has(item.id) || open.has(item.id) || errorsOf(item).length" v-show="open.has(item.id) || errorsOf(item).length" :field="field" :item="item">
                    <template #default="{ fields }">
                        <FieldList v-model="item.values" :fields="fields" :errors="errors" :error-key="(one) => `${keyOf(one)}.${item.id}`" :identifier="item.id" @uploading="emit('uploading', $event)" />
                    </template>
                </RepeaterItem>
            </li>
        </ul>
        <button type="button" class="button" @click="add"><i class="fas fa-plus" aria-hidden="true"></i> Add {{ /^[aeiou]/.test(field.noun) ? 'an' : 'a' }} {{ field.noun }}</button>
    </div>
</template>
