<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class MediaController extends ResourceController
{
    protected $singular = 'Media item';

    protected function query() {
        return parent::query()->with('images');
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'thumbnail', 'label' => 'Image', 'type' => 'image', 'sortable' => false, 'value' => fn($media) => $this->thumbnail($media)],
            ['key' => 'created_at', 'label' => 'Added', 'type' => 'date'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($media) {
        return [
            ['title' => 'Image', 'fields' => [$this->field('image-media', 'Image', 'images', null, [
                'single' => true,
                'existing' => $media->exists ? $media->staticImages->map(fn($image) => ['id' => $image->id, 'name' => $image->name, 'url' => $image->thumbnail_url])->values() : [],
                'upload' => route('admin.media.image.store', $media->identifier),
            ])]],
            ['title' => 'Details', 'fields' => [
                ...$this->nameFields($media),
                $this->field('content', 'Tooltip', 'text', $media->content, ['help' => 'Shown when someone points at it.']),
            ]],
            $this->activeSection($media, null, true),
        ];
    }
}
