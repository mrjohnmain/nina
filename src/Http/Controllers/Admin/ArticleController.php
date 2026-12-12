<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class ArticleController extends CollateralController
{
    protected function sections($record) {
        return [
            ['title' => 'Article', 'fields' => [
                ...$this->titleFields($record),
                $this->field('abstract', 'Abstract', 'textarea', $record->abstract, ['help' => 'A short introduction, for lists of articles.']),
                $this->richText($record, 'content', 'Content'),
            ]],
            $this->images($record),
            $this->files($record),
            $this->siteFields($record),
            $this->publishing($record),
            $this->grouping($record),
        ];
    }

    protected function viewUrl($record) {
        return route('article.category.index', [$record->path, 'preview' => true]);
    }
}
