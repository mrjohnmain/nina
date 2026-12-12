<?php

namespace MrJohnMain\Nina\Traits\Controller;

/**
 * Describes a page about one record, which resources/assets/js/panel/pages/RecordShow.vue draws.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait ShowsDetails {

    /**
     * @param string $title Heading
     * @param array $more Where it leads back to, a badge, actions, how to delete it, and its blocks
     * @return \Inertia\Response
     */
    protected function details($title, array $more) {
        return \Inertia\Inertia::render('RecordShow', ['title' => $title, 'blocks' => array_values(array_filter($more['blocks']))] + $more + ['badge' => null, 'actions' => [], 'delete' => null, 'tabs' => [], 'back' => null]);
    }

    protected function notice($text, $tone = 'info') {
        return ['type' => 'notice', 'text' => $text, 'tone' => $tone];
    }

    /** Values by name, leaving out any that are null. One can be [text, url] */
    protected function detailList($title, $details, $aside = false) {
        return ['type' => 'details', 'title' => $title, 'aside' => $aside, 'rows' => collect($details)->filter(fn($value) => $value !== null)->map(fn($value, $name) => [
            'name' => $name,
            'date' => $value instanceof \DateTimeInterface,
            'value' => $value instanceof \DateTimeInterface ? $value->format(DATE_ATOM) : (is_array($value) ? $value[0] : (string) $value),
            'url' => is_array($value) ? $value[1] : null,
        ])->values()];
    }

    protected function formBlock($title, $action, array $fields, array $more = []) {
        return $more + ['type' => 'form', 'title' => $title, 'action' => $action, 'method' => 'post', 'fields' => $fields, 'hidden' => [], 'submit' => 'Save', 'confirm' => null, 'style' => 'primary', 'aside' => false];
    }
}
