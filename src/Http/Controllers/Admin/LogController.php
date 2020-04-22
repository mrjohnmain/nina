<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LogController extends \MrJohnMain\Nina\Http\Controllers\HelpController
{
    /**
     * Show the main log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.log.index')
                    ->with('title', 'Logs')
                    ->with('access_logs', \MrJohnMain\Nina\Helpers\Log::accessByUser())
                    ->with('import_logs', \MrJohnMain\Nina\Helpers\Log::import())
                    ->with('export_logs', \MrJohnMain\Nina\Helpers\Log::export());
    }

    /**
     * Show the access log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function access()
    {
        return view('nina::admin.log.access')
                    ->with('title', 'Access Logs')
                    ->with('logs', \MrJohnMain\Nina\Helpers\Log::accessByUser(100));
    }

    /**
     * Show the import log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function import()
    {
        return view('nina::admin.log.import')
                    ->with('title', 'Import Logs')
                    ->with('logs', \MrJohnMain\Nina\Helpers\Log::import(100));
    }
    /**
     * Show the export log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function export()
    {
        return view('nina::admin.log.export')
                    ->with('title', 'Export Logs')
                    ->with('logs', \MrJohnMain\Nina\Helpers\Log::export(100));
    }
}
