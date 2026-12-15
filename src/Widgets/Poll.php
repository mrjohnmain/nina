<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;
use MrJohnMain\Nina\Models\Poll as PollModel;

/**
 * A one-question poll from the admin area, by reference or ID: Widget::poll('favourite-colour').
 * Each browser votes once, known by a cookie.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Poll implements Widget {

    public const COOKIE = 'nina_poll_voter';

    /** How long a browser is remembered as having voted */
    protected const COOKIE_MINUTES = 60 * 24 * 365;

    protected $poll;

    public function __construct(?Base $poll = null) {
        $this->poll = $poll;
    }

    /**
     * Count a vote, then show the results
     * @param Request $request Request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function process(Request $request) {
        if(!$this->poll->is_open) {
            throw ValidationException::withMessages(['option' => __('nina::poll.closed')]);
        }

        $input = $request->validate(['option' => ['required', Rule::exists('poll_options', 'id')->where('poll_id', $this->poll->id)]], ['option.*' => __('nina::poll.choose')]);
        $cookie = $request->cookie(self::COOKIE) ?: Str::random(40);

        try {
            $this->poll->votes()->create(['poll_option_id' => $input['option'], 'voter' => PollModel::voterKey($cookie)]);
        }
        catch(UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['option' => __('nina::poll.already')]);
        }

        Log::info('Poll widget vote counted', ['poll_id' => $this->poll->id]);

        $remember = cookie(self::COOKIE, $cookie, self::COOKIE_MINUTES);

        // Without JavaScript the form posted as usual, so the page itself comes back with the results
        return $request->ajax()
            ? response(view('nina::widget.poll.results')->with('poll', $this->poll)->render())->withCookie($remember)
            : back()->withCookie($remember);
    }

    public function render() {
        return view('nina::widget.poll')
                    ->with('poll', $this->poll)
                    ->with('show_form', $this->poll->is_open && !$this->poll->hasVoted(request()->cookie(self::COOKIE)))
                    ->render();
    }

    /**
     * @param string|int $reference Reference or ID
     * @return Widget|false
     */
    public static function load($reference) {
        $poll = Component::enabled('poll')
            ? PollModel::active()->with('options')->where(fn($query) => $query->where('reference', (string) $reference)->when(is_numeric($reference), fn($query) => $query->orWhere('id', $reference)))->first()
            : null;

        if($poll) {
            return new self($poll);
        }

        Log::warning('Poll widget reference not found', ['poll' => $reference]);

        return false;
    }
}
