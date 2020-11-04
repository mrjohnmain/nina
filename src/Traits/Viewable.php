<?php

namespace MrJohnMain\Nina\Traits;

use Jenssegers\Agent\Agent;
use MrJohnMain\Nina\Models\LogView;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Viewable {

    /**
     * URL relationship
     */
    public function logs()
    {
        return $this->morphMany(LogView::class, 'parent');
    }

    /*
     * Flag view
     * @return boolean
     */
    public function flagViewed() {
        $agent = new Agent();

        if($agent->isRobot())
            return false;

        $this->logs()->create([
            'user_id' => \Auth::id()
        ]);

        return static::withoutEvents(function() {
            return $this->update(['views' => $this->views + 1]);
        });
    }
}
