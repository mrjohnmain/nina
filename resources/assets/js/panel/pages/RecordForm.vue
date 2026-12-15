<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, ref, shallowRef } from 'vue';
import ActionButton from '../ActionButton.vue';
import FieldList from '../fields/FieldList.vue';
import { followNames, useFields } from '../fields/useFields.js';
import PageTabs from '../PageTabs.vue';
import { dateTime } from '../format.js';

const props = defineProps({ title: String, exists: Boolean, hidden: Object, sections: Array, updated: String, actions: Array, tabs: Array, back: Array, urls: Object, deleteWarning: { type: String, default: null } });

// What the form started with, which only being saved changes. An answer that says what is wrong also has a new identifier for
// a new record, and what stock is now, but uploads have the first identifier, and what was typed was about the first stock
const started = shallowRef({ hidden: props.hidden, sections: props.sections });
const hidden = computed(() => started.value.hidden);
const fields = computed(() => started.value.sections.flatMap((section) => section.fields));
const { form, uploads, busy, visible, nested, restart } = useFields(() => fields.value, () => hidden.value);

const root = ref(null);
const main = computed(() => started.value.sections.filter((section) => !section.aside));
const aside = computed(() => started.value.sections.filter((section) => section.aside));
// Rows and uploads are given IDs by being saved, so cannot be changed at the same time
const waits = (section) => form.processing && section.fields.some((field) => ['repeater', 'images', 'files'].includes(field.type));
const shown = (section) => section.note || section.fields.some(visible);

function save() {
    if (busy.value) return;

    const sent = JSON.stringify(form.values);
    const focused = document.activeElement;

    form.transform(nested).submit(props.exists ? 'put' : 'post', props.urls.save, {
        preserveScroll: true,
        // A new record gets a form of its own once saved
        preserveState: props.exists ? true : 'errors',
        onSuccess: async () => {
            await nextTick();
            started.value = { hidden: props.hidden, sections: props.sections };
            restart(sent);
        },
        onFinish: () => nextTick(() => document.activeElement === document.body && focused?.isConnected && focused.focus()),
        onError: () => nextTick(() => root.value?.querySelector('[aria-invalid="true"]')?.focus()),
    });
}

followNames(fields.value, () => form.values);

const warn = (event) => form.isDirty && event.preventDefault();
const onKey = (event) => {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 's') {
        event.preventDefault();
        save();
    }
};
const stopListening = router.on('before', (event) => {
    if (event.detail.visit.method === 'get' && !event.detail.visit.prefetch && form.isDirty && !form.processing && !window.confirm('Leave without saving your changes?')) {
        event.preventDefault();
    }
});

onMounted(() => {
    window.addEventListener('beforeunload', warn);
    document.addEventListener('keydown', onKey);
});

onBeforeUnmount(() => {
    stopListening();
    window.removeEventListener('beforeunload', warn);
    document.removeEventListener('keydown', onKey);
});
</script>

<template>
    <form ref="root" novalidate @submit.prevent="save">
        <header class="page-head form-head">
            <div>
                <Link :href="back[1]" class="back"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ back[0] }}</Link>
                <h1>{{ title || 'Untitled' }}</h1>
            </div>
            <div class="actions">
                <span v-if="form.isDirty" class="unsaved">Not saved</span>
                <ActionButton v-for="action in actions" :key="action.url" :action="action" />
                <a v-if="urls.view" :href="urls.view" target="_blank" rel="noopener" class="button">View <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                <button type="submit" class="button primary" :disabled="busy">{{ uploads ? 'Uploading…' : form.processing ? 'Saving…' : exists ? 'Save' : 'Create' }}</button>
            </div>
        </header>

        <PageTabs :tabs="tabs" />

        <p v-if="form.hasErrors" class="form-errors" role="alert"><i class="fas fa-circle-exclamation" aria-hidden="true"></i> Not saved. {{ Object.values(form.errors)[0] }}</p>

        <div class="form-columns" :class="{ single: !aside.length && !exists }">
            <div v-for="(column, index) in [main, aside]" :key="index" :class="index ? 'form-aside' : 'form-main'">
                <fieldset v-for="section in column" v-show="shown(section)" :key="section.title" class="card" :inert="waits(section)">
                    <legend>{{ section.title }}</legend>
                    <p v-if="section.note" class="field-help section-note">{{ section.note }}</p>
                    <FieldList v-model="form.values" :fields="section.fields.filter(visible)" :errors="form.errors" :identifier="hidden.identifier" :title="section.title" @uploading="uploads += $event" />
                </fieldset>

                <div v-if="index && exists" class="form-end">
                    <p v-if="updated">Last changed {{ dateTime(updated) }}</p>
                    <ActionButton v-if="urls.delete" :action="{ name: 'Delete', icon: 'trash', url: urls.delete, method: 'delete', style: 'quiet-danger', confirm: `Delete ${title}? It will no longer be on the site or in the admin area's lists.` + (deleteWarning ? ' ' + deleteWarning : '') }" />
                </div>
            </div>
        </div>
    </form>
</template>
