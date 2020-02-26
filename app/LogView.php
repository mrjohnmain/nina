<?php

namespace App;

class LogView extends Base
{
    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Design relationsip
     */
    public function design() {
        return $this->belongsTo(Design::class)->withTrashed();
    }

    /*
     * Log Export
     * @param \App\Design $design Design
     * @return \App\LogExport
     */
    public static function log($design) {
        $design->increment('views');

        return self::create([
            'user_id' => \Auth::id(),
            'design_id' => $design->id,
        ]);
    }
}
