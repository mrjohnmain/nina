<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use \MrJohnMain\Nina\Models\Media;

class MediaController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Thumbnail
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function thumbnail(Request $request, $id)
    {
        if(is_numeric($id)) {
            $media = Media::find($id);
        }
        else {
            $media = Media::findByReference($id);
        }

        if($media) {

            if(!$media->active && !$this->active_user->isAdmin())
                abort(403);

            if($image = $media->thumbnailImage()) {
                return $image;
            }

            $this->defaultThumbnail();
        }

        abort(404);
    }
}
