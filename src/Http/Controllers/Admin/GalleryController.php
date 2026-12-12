<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class GalleryController extends ResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\DescribesUploads;

    protected const DISPLAYS = ['mosaic' => 'Mosaic', 'carousel' => 'Carousel', 'zoom' => 'Zoom'];

    protected $singular = 'Gallery';

    protected function plural() {
        return config('nina.sections.gallery') === 'Gallery' ? 'Galleries' : $this->getCleanName();
    }

    protected function query() {
        return parent::query()->with(\MrJohnMain\Nina\Library\Component::enabled('media') ? ['images', 'media'] : ['images']);
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'thumbnail', 'label' => 'Image', 'type' => 'image', 'sortable' => false, 'value' => fn($gallery) => $this->thumbnail($gallery)],
            ['key' => 'display', 'label' => 'Shown as', 'value' => fn($gallery) => self::DISPLAYS[$gallery->display] ?? $gallery->display],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($gallery) {
        return [
            ['title' => 'Gallery', 'fields' => [
                ...$this->nameFields($gallery, 'Name', 'What it is called when it is embedded in other content.'),
                $this->field('display', 'Shown as', 'select', $gallery->display, ['options' => $this->options(self::DISPLAYS), 'required' => true]),
                $this->field('content', 'Description', 'richtext', $gallery->content),
            ]],
            $this->images($gallery),
            $this->siteFields($gallery),
            $this->activeSection($gallery),
        ];
    }

    protected function viewUrl($gallery) {
        return route('gallery.show', $gallery->id);
    }
}
