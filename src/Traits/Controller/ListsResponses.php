<?php

namespace MrJohnMain\Nina\Traits\Controller;

/**
 * A table of what people have sent through forms. What they sent cannot be changed.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait ListsResponses {

    use ShowsDetails;

    protected function filters() {
        return [
            'valid' => ['Received', fn($query) => $query->valid()],
            'held' => ['Held as spam', fn($query) => $query->blacklisted()],
        ];
    }

    protected function responseColumns() {
        return [
            ['key' => 'summary', 'label' => 'Response', 'sortable' => false, 'value' => fn($response) => \Str::limit((string) $response->responseValues->pluck('value')->first(fn($value) => filled($value)), 80) ?: 'Empty'],
            ['key' => 'created_at', 'label' => 'Received', 'type' => 'datetime'],
            ['key' => 'blacklist', 'label' => 'Status', 'type' => 'badge', 'value' => fn($response) => $response->blacklist ? ['Held as spam', 'neutral'] : ['Received', 'good']],
        ];
    }

    protected function search($query, $term) {
        $query->whereHas('responseValues', fn($values) => \MrJohnMain\Nina\Library\AdminSearch::matching($values, ['value'], $term));
    }

    protected function nameOf($response) {
        return 'the response from ' . $response->created_at->format('j M Y, H:i');
    }

    protected function canCreate() {
        return false;
    }

    protected function canEdit($response) {
        return false;
    }

    protected function canDelete($response) {
        return true;
    }

    protected function rowUrl($response) {
        return route('admin.form.response.show', [$response->form_id, $response->id]);
    }

    protected function deleteUrl($response) {
        return route('admin.form.response.destroy', [$response->form_id, $response->id]);
    }

    protected function rowActions($response) {
        return [
            ...($response->blacklist ? [$this->action('Release', 'shield', route('admin.form.response.release', [$response->form_id, $response->id]), ['confirm' => 'Release this response? Everyone who gets notifications will be emailed about it.'])] : []),
            $this->action('Email again', 'paper-plane', route('admin.form.response.resend', [$response->form_id, $response->id]), ['confirm' => 'Email this response again, to everyone who gets notifications?']),
        ];
    }
}
