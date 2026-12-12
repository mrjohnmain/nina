<script setup>
import { onMounted, ref } from 'vue';
import { http } from '../http.js';
import { toast } from '../toast.js';
import { ACCEPTED, upload } from './upload.js';

/** Items from the media library. They are attached straight away, and the form only says which is featured */
const props = defineProps({ field: { type: Object, required: true }, labelledBy: { type: String, required: true } });
const value = defineModel({ type: [Number, String], required: true });

const attached = ref([]);
const library = ref([]);
const chosen = ref([]);
const dialog = ref(null);
const busy = ref(false);

async function attempt(action) {
    busy.value = true;

    try {
        await action();
    } catch (error) {
        toast(error.message, true);
    }

    busy.value = false;
}

const refresh = () => attempt(async () => { attached.value = (await http(props.field.urls.attached)).data; });

const choose = () => attempt(async () => {
    library.value = (await http(props.field.urls.library)).data;
    chosen.value = library.value.filter((item) => item.selected).map((item) => item.id);
    dialog.value.showModal();
});

/** Put new images in the library, and with this record */
const add = (files) => attempt(async () => {
    const names = [];

    for (const file of files) names.push(await upload(props.field.urls.upload, props.field.identifier, file));

    await http(props.field.urls.attach, { method: 'POST', body: { media_id: chosen.value, 'image-media': { [props.field.identifier]: names } } });
    library.value = (await http(props.field.urls.library)).data;
    chosen.value = library.value.filter((item) => item.selected).map((item) => item.id);
    attached.value = (await http(props.field.urls.attached)).data;
});

const attach = () => attempt(async () => {
    await http(props.field.urls.attach, { method: 'POST', body: { media_id: chosen.value } });

    if (!chosen.value.includes(value.value)) value.value = '';
    dialog.value.close();
    attached.value = (await http(props.field.urls.attached)).data;
});

onMounted(refresh);
</script>

<template>
    <div role="group" :aria-labelledby="labelledBy">
        <ul v-if="attached.length" class="images">
            <li v-for="item in attached" :key="item.id" :class="{ featured: value === item.id }">
                <img :src="item.thumbnail" :alt="item.name" loading="lazy">
                <button type="button" :aria-pressed="value === item.id" :aria-label="`Feature ${item.name}`" title="Featured" @click="value = value === item.id ? '' : item.id"><i class="fas fa-star" aria-hidden="true"></i></button>
            </li>
        </ul>
        <button type="button" class="button" :disabled="busy" @click="choose">Choose from the media library</button>

        <dialog ref="dialog" class="confirm wide" aria-label="Media library">
            <h2>Media library</h2>
            <p v-if="!library.length">There is nothing in the library yet.</p>
            <div class="library">
                <label v-for="item in library" :key="item.id" :class="{ featured: chosen.includes(item.id) }">
                    <input v-model="chosen" type="checkbox" :value="item.id">
                    <img :src="item.thumbnail" alt="" loading="lazy">
                    <span>{{ item.name }}</span>
                </label>
            </div>
            <label class="drop">
                <input type="file" multiple :accept="ACCEPTED.images" :disabled="busy" aria-label="Add images to the library" @change="add([...$event.target.files]); $event.target.value = ''">
                <i class="fas fa-image" aria-hidden="true"></i> <u>Add new images</u> to the library
            </label>
            <div class="actions">
                <button type="button" class="button" @click="dialog.close()">Cancel</button>
                <button type="button" class="button primary" :disabled="busy" @click="attach">Use these</button>
            </div>
        </dialog>
    </div>
</template>
