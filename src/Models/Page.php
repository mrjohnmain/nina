<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Page extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Collatoral;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \MrJohnMain\Nina\Traits\Sequenced;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Check if can view
     * @return boolean
     */
    public function getCanViewAttribute() {
        return $this->active || (\Auth::check() && \Auth::user()->isAdmin());
    }
}
