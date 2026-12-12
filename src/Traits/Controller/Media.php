<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Media {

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
                $image->new_filename = basename($filename);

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
     * What a record has from the library
     * @return \Illuminate\Http\JsonResponse
     */
    public function data(Request $request, $id) {
        $record = $this->getRecord($id, true);

        return $this->listed($record->getMedia(), $record);
    }

    /**
     * Everything it could have
     * @return \Illuminate\Http\JsonResponse
     */
    public function list(Request $request, $id) {
        return $this->listed(\MrJohnMain\Nina\Models\Media::orderBy('name')->get(), $this->getRecord($id, true));
    }

    protected function listed($media, $record) {
        $selected = $record->getMedia()->pluck('id');

        return $this->sendResponse($media->map(fn($item) => ['id' => $item->id, 'name' => $item->name, 'thumbnail' => route('media.thumbnail', $item->id), 'selected' => $selected->contains($item->id)])->values());
    }
}
