<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;
use MrJohnMain\Nina\Models\NewsletterSubscriber;

/**
 * Signing up to a newsletter, confirmed by email before anyone counts. Its reference names the list:
 * Widget::newsletter() or Widget::newsletter('events')
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Newsletter implements Widget {

    /** How long before another confirmation email can go to the same address */
    public const WAIT_MINUTES = 10;

    protected $list = 'default';

    public function __construct(?Base $model = null) {
    }

    /**
     * Sign someone up, and email them to confirm. Says the same whatever happens, so that it cannot be
     * used to find out who is on the list.
     * @param Request $request Request
     * @return string
     */
    public function process(Request $request) {
        if($request->hny) {
            Log::info('Newsletter widget honeypot triggered', ['list' => $this->list]);

            return __('nina::newsletter.check');
        }

        $email = Str::lower($request->validate([
            'email' => 'required|email|max:255',
        ] + (\MrJohnMain\Nina\Library\Widget::captcha() ? ['g-recaptcha-response' => 'required|captcha'] : []))['email']);

        $subscriber = NewsletterSubscriber::firstOrNew(['email' => $email, 'list' => $this->list]);

        // Asking again so soon would only let someone fill another person's inbox
        $just_asked = $subscriber->status === 'pending' && $subscriber->updated_at?->gt(now()->subMinutes(self::WAIT_MINUTES));

        if(!$subscriber->is_subscribed && !$just_asked) {
            try {
                $subscriber->restart();
            }
            catch(\Illuminate\Database\UniqueConstraintViolationException $e) {
                // The same address was signed up at the same moment, and that sign-up sends the email
                return __('nina::newsletter.check');
            }

            Notification::routes(['mail' => $email])->notify(new \MrJohnMain\Nina\Notifications\Widget\NewsletterConfirmation($subscriber));

            Log::info('Newsletter widget confirmation sent', ['list' => $this->list, 'subscriber_id' => $subscriber->id]);
        }

        return __('nina::newsletter.check');
    }

    public function render() {
        return view('nina::widget.newsletter')
                    ->with('list', $this->list)
                    ->with('captcha', \MrJohnMain\Nina\Library\Widget::captcha())
                    ->render();
    }

    /**
     * @param string [$reference=null] Which list
     * @return Widget|false
     */
    public static function load($reference = null) {
        if(!Component::enabled('newsletter')) {
            Log::warning('Newsletter widget used without the newsletter component');

            return false;
        }

        $newsletter = new self();
        $newsletter->list = Str::slug((string) $reference) ?: 'default';

        return $newsletter;
    }
}
