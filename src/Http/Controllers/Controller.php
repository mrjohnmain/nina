<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    use \MrJohnMain\Nina\Traits\Controller\JSON;

    protected $active_user;

    /*
     * Constructor
     */
    public function __construct() {
    
        //Have to do it this waay as middleware hasn't loaded yet when the constructor is run
        $this->middleware(function ($request, $next) {
            $this->active_user = \Auth::user();

            return $next($request);
        });
    }
}
