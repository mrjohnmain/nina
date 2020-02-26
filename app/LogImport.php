<?php

namespace App;

class LogImport extends Base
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
     * Log Import
     * @param \App\Design $design Design
     * @param string $filename Filename
     * @return \App\LogImport
     */
    public static function log($design, $filename) {
        return self::create([
            'user_id' => \Auth::id(),
            'design_id' => $design->id,
            'filename' => $filename
        ]);
    }
}
