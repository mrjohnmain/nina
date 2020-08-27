<?php

namespace MrJohnMain\Nina\Traits;

use Jenssegers\Agent\Agent;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Collatoral {

    /*
     * Flag view
     * @return boolean
     */
    public function flagViewed() {
        $agent = new Agent();

        if($agent->isRobot())
            return false;

        return $this->update(['views' => $this->views + 1]);
    }
}
