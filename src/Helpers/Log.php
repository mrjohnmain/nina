<?php

namespace MrJohnMain\Nina\Helpers;

class Log
{
    /*
     * Get access log by user
     * @return \App\Collection
     */
    public static function accessByUser($limit = 10) {
        return \App\LogAccess::from('log_access AS la1')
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
     * Get import log
     * @return \App\Collection
     */
    public static function import($limit = 10) {
        return \App\LogImport::orderBy('id', 'desc')
                        ->limit($limit)
                        ->get();
    }

    /*
     * Get export log
     * @return \App\Collection
     */
    public static function export($limit = 10) {
        return \App\LogExport::orderBy('id', 'desc')
                        ->limit($limit)
                        ->get();
    }
}