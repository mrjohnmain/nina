<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class FaqController extends ResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\DescribesUploads;

    protected const SEARCHED = ['name', 'content'];

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Question'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function reorder() {
        return ['url' => route('admin.faq.sort'), 'name' => 'faq_id'];
    }

    protected function sections($faq) {
        return [
            ['title' => 'Question', 'fields' => [
                $this->field('name', 'Question', 'text', $faq->name, ['required' => true]),
                $this->richText($faq, 'content', 'Answer'),
            ]],
            $this->images($faq),
            $this->siteFields($faq),
            $this->activeSection($faq),
        ];
    }

    /**
     * Sort
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function doSort(Request $request) {
        return $this->saveOrder($request->faq_id);
    }
}
