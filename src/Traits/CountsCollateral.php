<?php

namespace MrJohnMain\Nina\Traits;

use MrJohnMain\Nina\Library\Component;

/**
 * Keeps how many products, posts and articles belong to something, such as a tag. Those of a component
 * that is off are left alone, as a site without it may not have its tables.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait CountsCollateral {

    /*
     * Cache
     */
    public function cache() {
        $data = [];

        foreach(['product', 'post', 'article'] as $type) {
            if(Component::enabled($type)) {
                $relation = ucfirst($type) . 's';

                $data[$type . '_count'] = $this->{lcfirst($relation)}()->count();
                $data['unregistered_live_' . $type . '_count'] = $this->{'unregisteredLive' . $relation}()->count();
                $data['registered_live_' . $type . '_count'] = $this->{'live' . $relation}()->count();
            }
        }

        if($data) {
            \DB::table($this->getTable())->where('id', $this->id)->update($data);
        }
    }
}
