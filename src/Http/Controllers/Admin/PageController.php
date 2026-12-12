<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Library\Page;

class PageController extends CollateralController
{
    protected const CONTENT_FIELDS = ['content', 'content_2', 'content_3', 'content_4'];

    protected function sections($record) {
        $templates = Page::templates();

        return [
            ['title' => 'Page', 'fields' => [
                ...$this->titleFields($record),
                $this->field('template', 'Template', 'select', $record->template, ['options' => $this->options($templates), 'placeholder' => 'Default']),
                ...collect(self::CONTENT_FIELDS)->map(fn($name, $index) => $this->richText($record, $name, $index ? 'Content, part ' . ($index + 1) : 'Content', $index ? [
                    'when' => ['field' => 'template', 'in' => $templates->keys()->filter(fn($template) => Page::sectionCount($template) > $index)->values()],
                ] : [])),
            ]],
            $this->images($record),
            $this->siteFields($record),
            $this->publishing($record),
        ];
    }

    protected function viewUrl($record) {
        return route('page.show', [$record->reference, 'preview' => true]);
    }
}
