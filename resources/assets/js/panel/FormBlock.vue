<script setup>
import { computed, nextTick, ref } from 'vue';
import ConfirmDialog from './ConfirmDialog.vue';
import FieldList from './fields/FieldList.vue';
import { useFields } from './fields/useFields.js';

/** A form on a page that is about something else, such as a reply to a help ticket */
const props = defineProps({ block: { type: Object, required: true } });
// As it started, since an answer that says what is wrong can have another identifier
const { fields: described, hidden } = props.block;
const { form, uploads, busy, visible, nested } = useFields(() => described, () => hidden);

const asking = ref(false);
const fields = computed(() => described.filter(visible));

function send() {
    form.transform(nested).submit(props.block.method, props.block.action, {
        preserveScroll: true,
        preserveState: 'errors',
        onFinish: () => { asking.value = false; },
        onError: () => nextTick(() => document.querySelector('[aria-invalid="true"]')?.focus()),
    });
}
</script>

<template>
    <form novalidate @submit.prevent="busy || (block.confirm ? asking = true : send())">
        <FieldList v-model="form.values" :fields="fields" :errors="form.errors" :identifier="hidden.identifier" :title="block.title" @uploading="uploads += $event" />
        <p v-if="form.hasErrors && !Object.keys(form.errors).some((key) => fields.some((field) => field.path.join('.') === key))" class="field-error">{{ Object.values(form.errors)[0] }}</p>
        <button type="submit" class="button" :class="block.style" :disabled="busy">{{ uploads ? 'Uploading…' : form.processing ? 'Sending…' : block.submit }}</button>
        <ConfirmDialog v-if="asking" :title="block.submit" :action="block.submit" :safe="block.style !== 'danger'" :busy="form.processing" @confirm="send" @close="asking = false">{{ block.confirm }}</ConfirmDialog>
    </form>
</template>
