<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Information extends Base
{
    use \MrJohnMain\Nina\Traits\Editable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'information';
}
