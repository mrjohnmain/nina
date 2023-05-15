<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Information extends Base
{
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'information';

    /*
     * Check if authorised
     * @return boolean
     */
    public function isAuthorised() {
        return \Auth::user()->isAuthor();
    }

    /**
     * Check if can edit
     * @return boolean
     */
    public function getCanEditAttribute() {
        return $this->isAuthorised();
    }

    /**
     * Check if can delete
     * @return boolean
     */
    public function getCanDeleteAttribute() {
        return $this->can_edit;
    }

    /**
     * Check if can preview
     * @return boolean
     */
    public function getCanPreviewAttribute() {
        return $this->can_edit;
    }
}
