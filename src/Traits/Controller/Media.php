<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Media {

    public function index(Request $request, $id) {

        $record = $this->getRecord($id, true);

        return view('nina::admin.media.embed.index')
                    ->with('title', 'Media for ' . ($record->exists ? $record->name : 'New Record'))
                    ->with('record', $record);
    }

    public function show(Request $request, $record_id, $media_id) {

        $record = $this->getRecord($record_id, true);

        if($media = \MrJohnMain\Nina\Models\Media::find($media_id)) {
            return view('nina::admin.media.embed.show')
                        ->with('record', $record)
                        ->with('media', $media);
        }

        abort(404);
    }

    public function store(Request $request, $id) {

        $record = $this->getRecord($id, true);

        if($request->media_id && is_array($request->media_id)) {

            $media = collect($request->media_id)->mapWithKeys(function($media_id) use ($record) {
                return [$media_id => ['identifier' => $record->identifier]];
            });

            $record->media()->sync($media);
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

                    $image->imageable_identifier = $media->identifier;

                    $media->images()->save($image);

                    $record->media()->attach($media->id, ['identifier' => $record->identifier]);

                }
            });

        }

        return $this->sendSuccess('Media attached successfully');
    }

    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request, $id) {

        $record = $this->getRecord($id, true);

        return datatables()->of($record->getMedia())
                    ->addColumn('thumbnail', function($media) {
                        return route('media.thumbnail', $media->id);
                    })
                    ->addColumn('selected', function($media) use ($record) {
                        return $record->hasMedia($media);
                    })
                    ->toJson();
    }

    /**
     * Get datatables
     * @return \Collection
     */
    public function list(Request $request, $id) {

        $record = $this->getRecord($id, true);

        return datatables()->of(\MrJohnMain\Nina\Models\Media::all())
                    ->addColumn('thumbnail', function($media) {
                        return route('media.thumbnail', $media->id);
                    })
                    ->addColumn('selected', function($media) use ($record) {
                        return $record->hasMedia($media);
                    })
                    ->toJson();
    }

}