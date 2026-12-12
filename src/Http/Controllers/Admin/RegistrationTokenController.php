<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Component;

class RegistrationTokenController extends ResourceController
{
    protected const SEARCHED = ['email'];

    protected const LEVELS = ['Standard', 'Author', 'Admin', 'Super', 'Mega'];

    protected $title = 'Invitation';

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function filters() {
        return [
            'waiting' => ['Waiting', fn($query) => $query->available()],
            'used' => ['Used', fn($query) => $query->used()],
            'expired' => ['Expired', fn($query) => $query->unused()->expired()],
        ];
    }

    /** Whoever can change or send one could otherwise make themselves an account above their own */
    protected function canEdit($token) {
        return parent::canEdit($token) && $token->level <= request()->user()->level;
    }

    protected function canDelete($token) {
        return parent::canDelete($token) && $token->level <= request()->user()->level;
    }

    protected function nameOf($token) {
        return $token->email;
    }

    protected function columns() {
        return [
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge', 'sortable' => false, 'value' => fn($token) => match(true) {
                $token->used => ['Used', 'good'],
                $token->expired => ['Expired', 'neutral'],
                !$token->sent_at => ['Not sent', 'neutral'],
                default => ['Waiting', 'info'],
            }],
            ['key' => 'level', 'label' => 'Level', 'value' => fn($token) => self::LEVELS[$token->level] ?? $token->level],
            ['key' => 'sent_at', 'label' => 'Sent', 'type' => 'datetime'],
            ['key' => 'expires_at', 'label' => 'Expires', 'type' => 'datetime'],
        ];
    }

    protected function rowActions($token) {
        return $token->used || !$this->canEdit($token) ? [] : [$this->action($token->sent_at ? 'Send again' : 'Send', 'paper-plane', route('admin.registration-token.resend', $token->id), ['confirm' => 'Email this invitation to ' . $token->email . '? It will then last for another ' . config('nina.registration-token.expiry-days') . ' days.'])];
    }

    protected function sections($token) {
        return [
            ['title' => 'Invitation', 'fields' => [
                $this->field('email', 'Email', 'email', $token->email, ['required' => true]),
                $this->field('expires_at', 'Expires', 'date', ($token->expires_at ?? now()->addDays((int) config('nina.registration-token.expiry-days')))->format('Y-m-d'), ['required' => true]),
                ...($token->exists ? [] : [$this->field('send_now', 'Email it now', 'switch', true)]),
            ]],
            ['title' => 'Access', 'aside' => true, 'fields' => [
                $this->field('level', 'Level', 'select', (int) $token->level, ['options' => $this->options(array_slice(self::LEVELS, 0, min(request()->user()->level, count(self::LEVELS) - 1) + 1)), 'required' => true]),
            ]],
            Component::enabled('category') ? $this->categories($token) : null,
        ];
    }

    protected function createRecord(array $input) {
        return tap(parent::createRecord($input), fn($token) => request()->boolean('send_now') ? $token->send($token->expires_at) : null);
    }

    protected function afterSaving($token) {
        return $this->to('index');
    }

    /**
     * Resend
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function resend(Request $request, $registration_token_id)
    {
        $token = $this->findRecord($registration_token_id);

        abort_unless($this->canEdit($token), 403);

        $token->resend();

        return $this->sendSuccess('The invitation has been sent');
    }
}
