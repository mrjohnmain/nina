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
                    ->with('access_logs', \MrJohnMain\Nina\Helpers\Log::accessByUser());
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
     * Show the activity log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function activity()
    {
        return view('nina::admin.log.activity')
                    ->with('title', 'Activity Logs')
                    ->with('logs', \MrJohnMain\Nina\Helpers\Log::activity(100));
    }

    /**
     * Show the URL log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function url()
    {
        return view('nina::admin.log.url')
                    ->with('title', 'URL Logs')
                    ->with('logs', \MrJohnMain\Nina\Helpers\Log::url(100));
    }

    /**
     * Show the category log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function activity()
    {
        return view('nina::admin.log.category')
                    ->with('title', 'Category Logs')
                    ->with('logs', \MrJohnMain\Nina\Helpers\Log::category(100));
    }

    /**
     * Show the view log page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function view()
    {
        return view('nina::admin.log.view')
                    ->with('title', 'View Logs')
                    ->with('logs', \MrJohnMain\Nina\Helpers\Log::view(100));
    }
}
