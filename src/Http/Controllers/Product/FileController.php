<?php

namespace MrJohnMain\Nina\Http\Controllers\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FileController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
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

        return response()->download($file->path(), $file->clean_filename);
    }
}