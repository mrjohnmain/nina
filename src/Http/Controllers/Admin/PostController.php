<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class PostController extends CollateralController
{
    protected function sections($record) {
        return [
            ['title' => 'Post', 'fields' => [
                ...$this->titleFields($record),
                $this->field('abstract', 'Abstract', 'textarea', $record->abstract, ['help' => 'A short introduction, for lists of posts.']),
                $this->richText($record, 'content', 'Content'),
            ]],
            $this->images($record),
            $this->siteFields($record),
            $this->publishing($record),
            $this->grouping($record),
        ];
    }

    protected function viewUrl($record) {
        return route('post.category.index', [$record->path, 'preview' => true]);
    }
}
