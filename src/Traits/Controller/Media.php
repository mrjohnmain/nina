<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Media {

    public function index(Request $request, $id) {

        if($record = $this->getRecord($id)) {
            return view('nina::admin.media.embed.index')
                        ->with('title', 'Media for ' . $record->name)
                        ->with('record', $record);
        }

        abort(404);
    }

    public function show(Request $request, $record_id, $media_id) {

        if($record = $this->getRecord($record_id)) {
            if($media = \MrJohnMain\Nina\Models\Media::find($media_id)) {
                return view('nina::admin.media.embed.show')
                            ->with('record', $record)
                            ->with('media', $media);
            }
        }

        abort(404);
    }

    public function store(Request $request, $id) {

        if($record = $this->getRecord($id)) {

            if($request->media_id && is_array($request->media_id)) {
                $record->media()->sync($request->media_id);
            }
            else {
                $record->media()->sync([]);
            }

            if(is_array($request->input('image-media.' . $record->identifier))) {
                collect($request->input('image-media.' . $record->identifier))->each(function($filename) use ($record) {
                    $image = new \MrJohnMain\Nina\Models\Image;
                    $image->type = 'media';
                    $image->new_filename = $filename;

                    if($image->hasNewFile()) {

                        $media = \MrJohnMain\Nina\Models\Media::createFromImage($image);

                        $media->images()->save($image);

                        $record->media()->attach($media);
                    }
                });

            }

            return $this->sendSuccess('Media attached successfully');

        }

        abort(404);
    }

    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request, $id) {

        if($record = $this->getRecord($id)) {

            return datatables()->of($record->media)
                        ->addColumn('thumbnail', function($media) {
                            return route('media.thumbnail', $media->id);
                        })
                        ->addColumn('selected', function($media) use ($record) {
                            return $record && $record->hasMedia($media);
                        })
                        ->toJson();
        }

        abort(404);
    }

    /**
     * Get datatables
     * @return \Collection
     */
    public function list(Request $request, $id) {
        if($record = $this->getRecord($id)) {

            return datatables()->of(\MrJohnMain\Nina\Models\Media::all())
                        ->addColumn('thumbnail', function($media) {
                            return route('media.thumbnail', $media->id);
                        })
                        ->addColumn('selected', function($media) use ($record) {
                            return $record && $record->hasMedia($media);
                        })
                        ->toJson();
        }

        abort(404);
    }

}