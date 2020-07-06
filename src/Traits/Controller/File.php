<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait File {
 
    public function show(Request $request, $parent_id, $file_id) {
        if($file = $this->getFile($file_id)) {
            if(!$this->checkParent($parent_id, $file))
                abort(403);

            return response()->download($file->path(), $file->clean_filename);
        }

        abort(404);
    }

    /**
     * Check parent
     * @param integer $id Parent ID
     * @return boolean
     */
    protected function checkParent($id, $file) {

        //This should only mean that the parent is new and not saved yet, so we have to say it's ok
        if(!$file->fileable)
            return true;

        $field = is_numeric($id) ? 'id' : 'identifier';

        if($file->fileable->$field != $id)
            return false;

        return $file->fileable->isAuthorised();
    }

    /**
     * Get image
     * @param integer $id File ID
     * @return boolean
     */
    protected function getFile($id) {

        if($file = \MrJohnMain\Nina\Models\File::find($id)) {
            if(!$file->can_view)
                abort(403);

            if(!$file->hasFile())
                abort(404);

            return $file;
        }

        return false;
    }
}