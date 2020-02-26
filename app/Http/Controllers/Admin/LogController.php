<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LogController extends \App\Http\Controllers\HelpController
{
    /**
     * Show the main log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('admin.log.index')
                    ->with('title', 'Logs')
                    ->with('access_logs', \App\Helper\Log::accessByUser())
                    ->with('import_logs', \App\Helper\Log::import())
                    ->with('export_logs', \App\Helper\Log::export());
    }

    /**
     * Show the access log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function access()
    {
        return view('admin.log.access')
                    ->with('title', 'Access Logs')
                    ->with('logs', \App\Helper\Log::accessByUser(100));
    }

    /**
     * Show the import log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function import()
    {
        return view('admin.log.import')
                    ->with('title', 'Import Logs')
                    ->with('logs', \App\Helper\Log::import(100));
    }
    /**
     * Show the export log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function export()
    {
        return view('admin.log.export')
                    ->with('title', 'Export Logs')
                    ->with('logs', \App\Helper\Log::export(100));
    }
}
