<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\NewsletterSubscriber;

/**
 * Confirming and leaving a newsletter from the links it emails. Each asks first, with a button, as
 * email scanners open links by themselves.
 */
class NewsletterController extends Controller
{
    public function confirm(Request $request, $token) {
        $subscriber = $this->find($token);

        if($request->isMethod('post') && !$subscriber->unsubscribed_at) {
            $subscriber->confirmed_at ??= now();
            $subscriber->save();
        }

        return $this->page($subscriber, 'confirm', $subscriber->is_subscribed ? __('nina::newsletter.confirmed') : null);
    }

    public function unsubscribe(Request $request, $token) {
        $subscriber = $this->find($token);

        if($request->isMethod('post')) {
            $subscriber->unsubscribed_at ??= now();
            $subscriber->save();
        }

        return $this->page($subscriber, 'leave', $subscriber->unsubscribed_at ? __('nina::newsletter.left') : null);
    }

    protected function find($token) {
        return NewsletterSubscriber::where('token', (string) $token)->first() ?? abort(404);
    }

    protected function page($subscriber, $what, $done) {
        $view = view()->exists('newsletter.show') ? view('newsletter.show') : view('nina::newsletter.show');

        return $view->with('title', __('nina::newsletter.' . $what . '-title'))
                    ->with('ask', __('nina::newsletter.' . $what . '-ask', ['email' => $subscriber->email]))
                    ->with('button', __('nina::newsletter.' . $what))
                    ->with('action', $what === 'confirm' ? route('newsletter.confirm', $subscriber->token) : route('newsletter.unsubscribe', $subscriber->token))
                    ->with('done', $done);
    }
}
