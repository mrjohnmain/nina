<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { toast } from '../toast.js';
import { ACCEPTED, preview, upload } from './upload.js';

const props = defineProps({ field: { type: Object, required: true }, identifier: { type: String, required: true }, labelledBy: { type: String, required: true } });
const emit = defineEmits(['uploading']);
const value = defineModel({ type: Object, required: true });

const accepted = ACCEPTED[props.field.type];
const over = ref(false);
const previews = ref([]);
const kept = computed(() => props.field.existing.filter((image) => !value.value.removed.includes(image.id)));

let pending = 0;
const count = (step) => {
    pending += step;
    emit('uploading', step);
};

async function add(files) {
    for (const file of props.field.single ? files.slice(0, 1) : files) {
        if (!accepted.split(',').some((extension) => file.name.toLowerCase().endsWith(extension))) {
            toast(`${file.name} is not a kind of file that can be used here.`, true);
            continue;
        }

        count(1);

        try {
            const name = await upload(props.field.upload, props.identifier, file);
            keep({ name, shown: file.name, url: props.field.type === 'images' ? await preview(file) : null });
        } catch (error) {
            toast(`${file.name} was not uploaded. ${error.message}`, true);
        }

        if (pending) count(-1);
    }
}

/** In one change, as the value does not have a first one until after this */
function keep(file) {
    const { added, removed } = value.value;
    const gone = props.field.single ? [...added, ...kept.value.map((one) => one.id)] : [];

    previews.value = [...(props.field.single ? [] : previews.value.filter((one) => one.name !== file.name)), file];
    value.value = {
        added: props.field.single ? [file.name] : [...added.filter((name) => name !== file.name), file.name],
        // One that was removed and is back is wanted again
        removed: [...removed, ...gone].filter((name) => name !== file.name),
    };
}

function removeAdded(name) {
    previews.value = previews.value.filter((image) => image.name !== name);
    value.value = { added: value.value.added.filter((one) => one !== name), removed: [...value.value.removed, name] };
}

// Whatever it belongs to was removed while one was on its way
onBeforeUnmount(() => pending && count(-pending));

// Once saved, they come back among those that exist
watch(() => props.field.existing, () => { previews.value = []; });
</script>

<template>
    <div role="group" :aria-labelledby="labelledBy">
        <ul v-if="kept.length || previews.length" :class="field.type">
            <li v-for="file in kept" :key="file.id">
                <img v-if="field.type === 'images'" :src="file.url" :alt="file.name" loading="lazy">
                <a v-else :href="file.url">{{ file.name }}</a>
                <button type="button" :aria-label="`Remove ${file.name}`" @click="value = { ...value, removed: [...value.removed, file.id] }"><i class="fas fa-xmark" aria-hidden="true"></i></button>
            </li>
            <li v-for="file in previews" :key="file.name">
                <img v-if="file.url" :src="file.url" :alt="file.shown">
                <span v-else>{{ file.shown }}</span>
                <button type="button" :aria-label="`Remove ${file.shown}`" @click="removeAdded(file.name)"><i class="fas fa-xmark" aria-hidden="true"></i></button>
            </li>
        </ul>
        <label class="drop" :class="{ over }" @dragover.prevent="over = true" @dragleave="over = false" @drop.prevent="over = false; add([...$event.dataTransfer.files])">
            <input type="file" :multiple="!field.single" :accept="accepted" :aria-labelledby="labelledBy" @change="add([...$event.target.files]); $event.target.value = ''">
            <i :class="`fas fa-${field.type === 'images' ? 'image' : 'file'}`" aria-hidden="true"></i> Drop {{ field.single ? 'an image' : field.type }} here, or <u>choose {{ field.single ? 'one' : 'them' }}</u>
        </label>
    </div>
</template>
