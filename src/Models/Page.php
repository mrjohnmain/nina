<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Interfaces\Collatoral;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Page extends Base implements Collatoral
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Viewable;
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

    /*
     * Check if registered only
     * @return boolean
     */
    public function isRegisteredOnly() {
        return (!$this->active || $this->registered);
    }

    /*
     * Cache
     */
    public function cache() {
        $this->update(['registered_only' => $this->registered]); //Little bit moot but makes it compatible with other collatoral
    }
}
