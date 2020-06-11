<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Post;

use Illuminate\Http\Request;
use\MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Image;
use Illuminate\Support\Facades\Validator;

class ImageController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    public function store(Request $request, $id) {
        return $this->importFile($request, 'file');
    }

    /**
     * Import uploaded files
     * @param Request $request Request
     * @param string $upload_reference The upload reference from the form
     * @param string $error Error message (pass by reference)
     * @return boolean
     */
    protected function importFiles(Request $request, $upload_reference, &$error) {
        if($file_upload = $request->file($upload_reference)) {

            if(\MrJohnMain\Nina\Library\Asset::pathWritable(config('nina.path.image.asset.post'))) {

                $image = \MrJohnMain\Nina\Library\Asset::load($file_upload);

                if($image->save(config('nina.path.image.embed.post'))) {
                    $error = $image->error();
                    return response()->json(['location' => $image->getUrl()]);
                }
            }
            else {
                $error = 'Asset folder is not writable';
                return false;
            }
        }

        return true;
    }
}
