<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Product\Option;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ImageController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    public function index(Request $request, $product_id, $product_option_id) {
        if(!is_numeric($product_id) || !is_numeric($product_option_id))
            return $this->sendResponse([]);

        if($product = \MrJohnMain\Nina\Models\Product::find($product_id)) {

            if($product_option = $product->options()->where('product_options.id', $product_option_id)->first())

            $images = $product_option->images->map(function($image) use ($product, $product_option) {
                return ['id' => $image->id, 'name' => $image->name, 'size' => $image->size, 'dataURL' => route('product.option.image.thumbnail', [$product->id, $product_option->id, $image->id])];
            });

            return $this->sendResponse($images);
        }

        abort(404);
    }

    public function show(Request $request, $product_id, $product_option_id) {
        if(is_numeric($id))
            $image = \MrJohnMain\Nina\Models\Image::withTrashed()->find($id);
        else
            $image = \MrJohnMain\Nina\Models\Image::withTrashed()->where('temp_id', $id)->first();

        if(!$image)
            return response('File not found');

        if(!$image->isAuthorised())
            return response('Not authorised');

        if(!$image->hasFile())
            return response('File not found');

        return response()->download($image->path(), $image->clean_filename);
    }

    public function store(Request $request, $id) {
        if($this->importFiles($request, 'file', $error))
            return $this->sendSuccess();
        else {
            return $this->sendFailure($error);
        }
    }

    /**
     * Import uploaded files
     * @param Request $request Request
     * @param string $upload_reference The upload reference from the form
     * @param string $error Error message (pass by reference)
     * @return boolean
     */
    protected function importFiles(Request $request, $upload_reference, &$error) {
        if($files = $request->file($upload_reference)) {

            if(\MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.image.upload.product-option'))) {

                //So we can handle singles and multiples the same way
                if(!is_array($files))
                    $files = [$files];

                foreach($files as $file_upload) {
                    $file = \MrJohnMain\Nina\Library\File::load($file_upload);

                    if(!$file->save(config('nina.path.image.upload.product-option'))) {
                        $error = $file->error();
                        return false;
                    }
                }
            }
            else {
                $error = 'Upload folder is not writable';
                return false;
            }
        }

        return true;
    }
}
