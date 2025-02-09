<?php

namespace MrJohnMain\Nina\Helpers;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Log
{
    /*
     * Get access log by user
     * @return \Collection
     */
    public static function accessByUser($limit = 10) {
        return \MrJohnMain\Nina\Models\LogAccess::from('log_access AS la1')
                        ->select('la1.*')
                        ->leftjoin('log_access AS la2', function($join) {
                            $join->on('la1.user_id', '=', 'la2.user_id');
                            $join->on('la1.id', '<', 'la2.id');
                        })->whereNull('la2.id')
                        ->orderBy('la1.created_at', 'desc')
                        ->limit($limit)
                        ->get();
    }

    /*
     * Get activity log
     * @return \Collection
     */
    public static function activity($limit = 10) {
        return \MrJohnMain\Nina\Models\LogActivity::orderBy('id', 'desc')
                        ->limit($limit)
                        ->get();
    }

    /*
     * Get url log
     * @return \Collection
     */
    public static function url($limit = 10) {
        return \MrJohnMain\Nina\Models\LogUrl::orderBy('id', 'desc')
                        ->limit($limit)
                        ->get();
    }

    /*
     * Get category log
     * @return \Collection
     */
    public static function category($limit = 10) {
        return \MrJohnMain\Nina\Models\LogCategory::orderBy('id', 'desc')
                        ->limit($limit)
                        ->get();
    }

    /*
     * Get view log
     * @return \Collection
     */
    public static function view($limit = 10) {
        return \MrJohnMain\Nina\Models\LogView::orderBy('id', 'desc')
                        ->limit($limit)
                        ->get();
    }
}