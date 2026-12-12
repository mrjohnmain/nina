<?php

namespace MrJohnMain\Nina\Traits\Controller;

use MrJohnMain\Nina\Library\Component;

/**
 * Describes the parts of a record's form that send files, whose routes are named after it.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait DescribesUploads {

    protected function images($record) {
        $type = $this->getRouteName();

        if(config('nina.media-for-images') && \Illuminate\Support\Facades\Route::has('admin.' . $type . '.media.store')) {
            return Component::enabled('media') ? ['title' => 'Media', 'fields' => [$this->field('featured_media_id', 'Media', 'media', $record->featuredMedia()?->id, ['identifier' => $record->identifier, 'urls' => [
                'upload' => route('admin.media.image.store', $record->identifier),
                'attached' => route('admin.' . $type . '.media.data', $record->identifier),
                'library' => route('admin.' . $type . '.media.list', $record->identifier),
                'attach' => route('admin.' . $type . '.media.store', $record->identifier),
            ]])]] : null;
        }

        return ['title' => 'Images', 'fields' => [$this->field('image-' . $type, 'Images', 'images', null, [
            'existing' => $record->exists ? $record->staticImages->map(fn($image) => ['id' => $image->id, 'name' => $image->name, 'url' => $image->thumbnail_url])->values() : [],
            'upload' => route('admin.' . $type . '.image.store', $record->identifier),
        ])]];
    }

    protected function richText($record, $name, $label, array $more = []) {
        return $this->field($name, $label, 'richtext', $record->$name, ['upload' => route('admin.' . $this->getRouteName() . '.image.storeMedia', $record->identifier)] + $more);
    }

    protected function files($record) {
        $type = $this->getRouteName();

        return ['title' => 'Files', 'fields' => [$this->field('file-' . $type, 'Files', 'files', null, [
            'existing' => $record->exists ? $record->files->map(fn($file) => ['id' => $file->id, 'name' => $file->name, 'url' => $file->url])->values() : [],
            'upload' => route('admin.' . $type . '.file.store', $record->identifier),
        ])]];
    }
}
