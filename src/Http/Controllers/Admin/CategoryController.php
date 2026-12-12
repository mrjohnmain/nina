<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Models\Category;

class CategoryController extends ResourceController
{
    protected const KINDS = ['post' => 'Posts', 'article' => 'Articles', 'product' => 'Products'];

    protected const SEARCHED = ['hierarchical_name', 'reference'];

    protected $default_sort_column = 'hierarchical_name';

    /** Only for what the site uses */
    protected function kinds() {
        return collect(self::KINDS)->filter(fn($name, $kind) => Component::enabled($kind))->map(fn($name, $kind) => config('nina.sections.' . $kind, $name));
    }

    protected function columns() {
        return [
            ['key' => 'hierarchical_name', 'label' => 'Name'],
            ['key' => 'reference', 'label' => 'Reference'],
            ['key' => 'kinds', 'label' => 'For', 'sortable' => false, 'value' => fn($category) => $this->kinds()->filter(fn($name, $kind) => $category->$kind)->implode(', ')],
            ['key' => 'registered', 'label' => 'Members only', 'type' => 'boolean'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function actions($category = null) {
        return $category ? [] : [$this->action('Recalculate', 'rotate', route('admin.category.resync'))];
    }

    protected function sections($category) {
        // A category cannot be below itself
        $parents = Category::orderBy('hierarchical_name')->when($category->exists, fn($query) => $query->whereNotIn('id', $category->subtreeIds()))->pluck('hierarchical_name', 'id');

        return [
            ['title' => 'Category', 'fields' => [
                ...$this->nameFields($category, 'Name', 'Part of the address of everything in it.'),
                $this->field('parent_id', 'Within', 'select', $category->parent_id, ['options' => $this->options($parents), 'placeholder' => 'Nothing, so it is at the top']),
                $this->field('content', 'Description', 'textarea', $category->content),
            ]],
            $this->siteFields($category),
            ['title' => 'Used for', 'aside' => true, 'fields' => $this->kinds()->map(fn($name, $kind) => $this->field($kind, $name, 'switch', (bool) $category->$kind))->values()->all()],
            ['title' => 'Publishing', 'aside' => true, 'fields' => [
                $this->field('active', 'Active', 'switch', (bool) $category->active),
                $this->field('registered', 'Members only', 'switch', (bool) $category->registered, ['help' => 'Also hides everything in it from visitors who have not logged in.']),
            ]],
        ];
    }

    /**
     * Resync
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function resync(Request $request)
    {
        \MrJohnMain\Nina\Library\Cache::categories();

        return $this->sendSuccess('The categories have been recalculated');
    }
}
