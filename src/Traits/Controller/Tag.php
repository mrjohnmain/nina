<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Tag {

    /**
     * Data for tag cloud
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function data(Request $request)
    {
        $has_field = 'has_live_' . \Str::plural($this->type);
        $count_field = 'live_' . \Str::plural($this->type) . '_count';

        $tags = \MrJohnMain\Nina\Models\Tag::where($has_field, true)->get();

        $data = $tags->map(function($tag) {
            return ['text' => $tag->name, 'weight' => $tag->count_field, 'html' => ['data-url' => route($this->type . '.tag.show', $tag->name)]];
        });

        $steps = $tags->max(function($tag) {
            return $tag->count_field;
        });

        return response()->json(['data' => $data, 'steps' => $steps]);
    }

    /**
     * Show tag
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $tag_name)
    {
        $view = view()->exists($this->type . '.tag.show') ? view($this->type . '.tag.show') : view('nina::' . $this->type . '.tag.show');

        return $view->with('title', $tag_name)
                    ->with('tag_name', $tag_name)
                    ->with(\Str::plural($this->type), \MrJohnMain\Nina\Library\Tag::displayRecords($this->type, $tag_name));
    }
}