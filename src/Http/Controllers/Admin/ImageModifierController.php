<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use MrJohnMain\Nina\Library\File;
use MrJohnMain\Nina\Library\Image as ImageLibrary;
use MrJohnMain\Nina\Models\Image;
use MrJohnMain\Nina\Models\TempImage;

use MrJohnMain\Nina\Http\Requests\ImageModifier as ImageModifierRequest;

class ImageModifierController extends Controller
{
    use \MrJohnMain\Nina\Traits\Controller\JSON;

    /**
     * Store action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {
        return view('nina::admin.image-modifier.index', ['title' => 'Image Modifier', 'id' => date('U')]);
    }

    /**
     * Store action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(ImageModifierRequest $request) {

        if(!is_array($request->input('image-modifier.' . $request->id))) {
            return $this->sendFailure('No images uploaded');
        }

        $files = collect($request->input('image-modifier.' . $request->id))->map(function($filename) use ($request) {
            $image = new TempImage;
            $image->filename = $filename;
            $image->type = 'modifier';

            $operation = 'passthrough';
            $arguments = [];
            $quality = 85;

            if($request->height && is_numeric($request->height)) {
                $operation = 'height';
                $arguments['height'] = $request->height;

            }
            elseif($request->width && is_numeric($request->width)) {
                $operation = 'width';
                $arguments['width'] = $request->width;
            }

            $file = null;

            do {
                //If we're going round again then we don't need the previous version
                if($file) {
                    unlink($file);
                }

                $file = ImageLibrary::save($image, $operation, $arguments, $quality, $request->watermark);
                $quality -= 10;
            }
            while(!is_null($request->size) && filesize($file) >= ($request->size * 1000) && $quality >= 10);

            return $file;

        });

        $zip = new \ZipArchive();

        $file_name = $request->id . '.zip';

        if(File::pathWritable(storage_path('modifier'))) {

            $path = storage_path('modifier' . DIRECTORY_SEPARATOR . $file_name);

            if ($zip->open($path, \ZipArchive::CREATE))
            {
                $files->each(function($file) use ($zip) {
                    $zip->addFile($file, basename($file));
                });

                $zip->close();
            }

            $files->each(function($file) {
                @unlink($file);
            });

            return view('nina::admin.image-modifier.modified', ['id' => $request->id]);
        }

        return $this->sendFailure('Could not create archive');

    }

    public function show(Request $request, $id) {
        $file_name = $id . '.zip';
        $path = storage_path('modifier' . DIRECTORY_SEPARATOR . $file_name);
        return response()->download($path);
    }
        
}