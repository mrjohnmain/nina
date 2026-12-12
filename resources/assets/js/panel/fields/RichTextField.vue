<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import '../../modules/tinymce.js';
import { dark } from '../theme.js';
import { http } from '../http.js';

const ASSETS = '/vendor/mrjohnmain/nina/tinymce';

const props = defineProps({ field: { type: Object, required: true }, labelledBy: { type: String, required: true } });
const value = defineModel({ type: String, required: true });

const area = ref(null);
let editor;
let generation = 0;

async function start() {
    const mine = ++generation;
    const skin = dark.value ? 'oxide-dark' : 'oxide';

    editor?.remove();
    editor = null;
    area.value.value = value.value;

    const [created] = await window.tinymce.init({
        target: area.value,
        license_key: window.NINA_TINYMCE_LICENSE_KEY || 'gpl',
        base_url: ASSETS,
        skin,
        skin_url: `${ASSETS}/skins/ui/${skin}`,
        content_css: dark.value ? 'dark' : 'default',
        plugins: 'anchor autolink charmap code emoticons fullscreen image link lists media pagebreak searchreplace visualblocks wordcount',
        toolbar: 'styles | bold italic underline | bullist numlist | link image media | undo redo | alignleft aligncenter alignright alignjustify | fontfamily fontsize | strikethrough forecolor backcolor | outdent indent | emoticons code fullscreen',
        toolbar_mode: 'sliding',
        font_size_formats: '8pt 9pt 10pt 11pt 12pt 13pt 14pt 15pt 16pt 17pt 18pt 20pt 22pt 24pt 36pt',
        menubar: false,
        branding: false,
        promotion: false,
        height: props.field.upload ? 520 : 320,
        invalid_elements: 'script',
        iframe_aria_text: props.field.label,
        relative_urls: false,
        remove_script_host: false,
        automatic_uploads: Boolean(props.field.upload),
        images_reuse_filename: true,
        // Some records have nowhere to keep them, and only take the address of an image
        images_upload_handler: props.field.upload && (async (blob) => {
            const body = new FormData();
            body.append('file', blob.blob(), blob.filename());

            return (await http(props.field.upload, { method: 'POST', body })).location;
        }),
        setup: (one) => {
            one.on('change input undo redo', () => { value.value = one.getContent(); });
            // Its text is in a frame, which keeps what is typed there from the form's own shortcut
            one.addShortcut('meta+s', 'Save', () => document.dispatchEvent(new KeyboardEvent('keydown', { key: 's', ctrlKey: true })));
        },
    });

    // The form was left, or the theme changed, before it was ready
    if (mine !== generation) created?.remove();
    else editor = created;
}

// The server may have cleaned what was saved. Anything typed here is already what the editor has
watch(value, (now) => {
    if (editor && now !== editor.getContent()) editor.setContent(now);
});

watch(dark, () => nextTick(start));
onMounted(start);
onBeforeUnmount(() => {
    generation++;
    editor?.remove();
});
</script>

<template>
    <div role="group" :aria-labelledby="labelledBy" class="rich" :class="{ short: !field.upload }"><textarea ref="area" :aria-label="field.label"></textarea></div>
</template>
