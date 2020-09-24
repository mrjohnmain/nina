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
        if(\Auth::check())
            $count_field = 'registered_live_' . $this->type . '_count';
        else
            $count_field = 'unregistered_live_' . $this->type . '_count';

        $tags = \MrJohnMain\Nina\Models\Tag::where($count_field, '>', 0)->get();

        $data = $tags->map(function($tag) use ($count_field) {
            return ['text' => $tag->name, 'weight' => $tag->$count_field, 'html' => ['data-url' => route($this->type . '.tag.show', $tag->name)]];
        });

        return response()->json(['data' => $data, 'steps' => 10]);
    }

    /**
     * Show tag
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $tag_name)
    {
        if($tag = \MrJohnMain\Nina\Models\Tag::where('reference', \Str::kebab($tag_name))->first()) {

            $view = view()->exists($this->type . '.tag.show') ? view($this->type . '.tag.show') : view('nina::' . $this->type . '.tag.show');

            return $view->with('title', $tag_name)
                        ->with('filter', $tag_name)
                        ->with(\Str::plural($this->type), \MrJohnMain\Nina\Library\Tag::visibleRecords($this->type, $tag_name));
        }

        abort(404);
    }
}