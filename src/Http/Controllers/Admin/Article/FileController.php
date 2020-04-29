<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Article;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FileController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    public function index(Request $request, $id) {
        if(!is_numeric($id))
            return $this->sendResponse([]);

        if($article = \MrJohnMain\Nina\Models\Article::find($id)) {
            $files = $article->files->map(function($file) use ($article) {
                return ['id' => $file->id, 'name' => $file->name, 'size' => $file->size];
            });

            return $this->sendResponse($files);
        }

        abort(404);
    }

    public function show(Request $request, $id) {
        if(is_numeric($id))
            $file = \MrJohnMain\Nina\Models\File::withTrashed()->find($id);
        else
            $file = \MrJohnMain\Nina\Models\File::withTrashed()->where('temp_id', $id)->first();

        if(!$file)
            return response('File not found');

        if(!$file->isAuthorised())
            return response('Not authorised');

        if(!$file->hasFile())
            return response('File not found');

        return response()->download($file->path(), $image->clean_filename);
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

            if(\MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.file.upload.article'))) {

                //So we can handle singles and multiples the same way
                if(!is_array($files))
                    $files = [$files];

                foreach($files as $file_upload) {
                    $file = \MrJohnMain\Nina\Library\File::load($file_upload);

                    if(!$file->save(config('nina.path.file.upload.article'))) {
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