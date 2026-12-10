<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\HelpCommentObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([HelpCommentObserver::class])]
class HelpComment extends Base
{
    use \MrJohnMain\Nina\Traits\File;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $plain_text_content = true;

    /*
     * Help relationship
     */
    public function help() {
        return $this->belongsTo(Help::class);
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function getAuthorisedAttribute() {
        return $this->help->authorised;
    }
}
