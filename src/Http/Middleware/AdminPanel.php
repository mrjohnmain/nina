<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\AdminShell;

/**
 * Gives the admin area's Vue pages what they all need.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class AdminPanel extends \Inertia\Middleware
{
    protected $rootView = 'nina::layouts.panel';

    // A site may use Inertia for its own pages, and this must not depend on how
    protected $withoutSsr = ['admin', 'admin/*'];

    /**
     * Handle the incoming request.
     *
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next)
    {
        return parent::handle($request, fn($request) => $this->answer($request, $next($request)));
    }

    /** With an ID, as going back in the browser's history brings it back */
    protected function notice(Request $request)
    {
        $problem = $request->session()->get('problem');
        $text = $problem ?? $request->session()->get('message');

        return is_string($text) ? ['id' => \Illuminate\Support\Str::random(12), 'text' => $text, 'bad' => $problem !== null] : null;
    }

    /** Actions that say how they went as JSON, such as shipping an order, say so on the page that a Vue one came from */
    protected function answer(Request $request, $response)
    {
        if(!$request->inertia() || !$response instanceof JsonResponse || $response->headers->has('X-Inertia') || !isset($response->getData(true)['success'])) {
            return $response;
        }

        ['success' => $success, 'message' => $message] = $response->getData(true);

        return redirect()->back(fallback: route('admin.index'))->with($success ? 'message' : 'problem', $message);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request)
    {
        return array_merge(parent::share($request), [
            'shell' => fn() => AdminShell::props($request->user()),
            'description' => fn() => AdminShell::description(),
            // Always, so that a page which only asks for part of itself again does not keep an old one
            'notice' => \Inertia\Inertia::always(fn() => $this->notice($request)),
        ]);
    }
}
