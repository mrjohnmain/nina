<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class LinkController extends ResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\DescribesUploads;

    protected const SEARCHED = ['name', 'url'];

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Title'],
            ['key' => 'url', 'label' => 'Goes to'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function reorder() {
        return ['url' => route('admin.link.sort'), 'name' => 'link_id'];
    }

    protected function sections($link) {
        return [
            ['title' => 'Link', 'fields' => [
                $this->field('name', 'Title', 'text', $link->name, ['required' => true]),
                $this->field('url', 'Goes to', 'text', $link->url, ['required' => true, 'help' => 'The full address of another site, or one within this one such as /about.']),
                $this->field('content', 'Description', 'textarea', $link->content),
                $this->field('new_window', 'Open in a new window', 'switch', (bool) $link->new_window),
            ]],
            $this->images($link),
            $this->siteFields($link),
            $this->activeSection($link),
        ];
    }

    /**
     * Sort
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function doSort(Request $request) {
        return $this->saveOrder($request->link_id);
    }
}
