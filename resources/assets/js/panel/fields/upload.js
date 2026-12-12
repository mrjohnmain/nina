import { http } from '../http.js';

export const ACCEPTED = {
    images: '.png,.gif,.jpg,.jpeg,.tif,.tiff,.ico',
    files: '.doc,.docx,.pdf,.xls,.xlsx,.ppt,.pptx,.txt,.rtf,.zip',
};

/** An address to show a file at before it is saved. The Content Security Policy does not allow blob: ones */
export const preview = (file) => new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => resolve(reader.result);
    reader.onerror = () => reject(new Error('It could not be read.'));
    reader.readAsDataURL(file);
});

/**
 * Send a file ahead of the form that uses it. Its name starts with the record's identifier, which
 * keeps it apart from other records' and is how the form then refers to it
 */
export async function upload(url, identifier, file) {
    const name = `${identifier}-${file.name}`;
    const body = new FormData();
    body.append('file', file, name);
    await http(url, { method: 'POST', body });

    return name;
}
