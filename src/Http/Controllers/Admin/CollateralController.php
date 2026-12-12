<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Category;

/**
 * Content that is published on the site, such as a post.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
abstract class CollateralController extends ResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\DescribesUploads;

    protected $default_sort_column = 'updated_at';
    protected $default_sort_direction = 'desc';

    protected function filters() {
        return [
            'live' => ['Live', fn($query) => $query->live()],
            'scheduled' => ['Scheduled', fn($query) => $query->active()->where('published_at', '>', now())],
            'draft' => ['Drafts', fn($query) => $query->inactive()],
        ];
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Title'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge', 'sortable' => false],
            ['key' => 'published_at', 'label' => 'Published', 'type' => 'date'],
            ['key' => 'updated_at', 'label' => 'Edited', 'type' => 'date'],
            ['key' => 'views', 'label' => 'Views', 'type' => 'number'],
        ];
    }

    protected function cell($record, $column) {
        if($column['key'] !== 'status') {
            return parent::cell($record, $column);
        }

        return match(true) {
            !$record->active => ['Draft', 'neutral'],
            !$record->live => ['Scheduled', 'info'],
            (bool) $record->registered_only => ['Members only', 'info'],
            default => ['Live', 'good'],
        };
    }

    protected function titleFields($record) {
        return [
            $this->field('name', 'Title', 'text', $record->name, ['required' => true]),
            $this->field('subtitle', 'Subtitle', 'text', $record->subtitle),
            $this->field('reference', 'Reference', 'text', $record->reference, ['required' => true, 'help' => 'The last part of its address.', 'slugOf' => $record->exists ? null : 'name']),
        ];
    }

    protected function publishing($record) {
        return ['title' => 'Publishing', 'aside' => true, 'fields' => [
            $this->field('active', 'Active', 'switch', (bool) $record->active, ['help' => 'Anything inactive is a draft that visitors cannot see.']),
            $this->field('registered', 'Members only', 'switch', (bool) $record->registered, ['help' => 'Visitors have to log in to see it.']),
            $this->field('published_at', 'Publish date', 'date', ($record->published_at ?? now())->format('Y-m-d'), ['required' => true]),
        ]];
    }

    protected function grouping($record) {
        $type = $this->getRouteName();

        return ['title' => 'Categories and tags', 'aside' => true, 'fields' => [
            $this->field('category_id', 'Categories', 'choices', $record->categories->pluck('id'), ['options' => $this->options(Category::where($type, true)->orderBy('hierarchical_name')->pluck('hierarchical_name', 'id'))]),
            $this->field('tag', 'Tags', 'tags', $record->tags->pluck('name')),
        ]];
    }
}
