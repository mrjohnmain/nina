<?php

namespace MrJohnMain\Nina\Http\Controllers\Auth;

use MrJohnMain\Nina\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    public function __construct()
    {
        $this->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':5,1,password-email')->only('sendResetLinkEmail');
    }

    /**
     * Display the form to request a password reset link.
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        $view = view()->exists('auth.passwords.email') ? view('auth.passwords.email') : view('nina::auth.passwords.email');

        return $view->with('title', 'Password Reset');
    }
}
