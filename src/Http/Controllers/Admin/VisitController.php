<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Library\Visits;
use MrJohnMain\Nina\Models\LogVisit;

/**
 * Everything the visits component has recorded, which the dashboard adds up.
 */
class VisitController extends ResourceController
{
    protected const SEARCHED = ['path', 'referrer', 'referrer_url', 'search_term', 'campaign', 'ip'];

    protected $title = 'Visit';

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function getClassName() {
        return LogVisit::class;
    }

    protected function query() {
        return parent::query()->with('user');
    }

    protected function filters() {
        return [
            'arrivals' => ['Arrivals', fn($query) => $query->where('entry', true)->where('found', true)],
            'search' => ['From searching', fn($query) => $query->where('source', 'search')],
            'missing' => ['Missing pages', fn($query) => $query->where('found', false)],
        ];
    }

    protected function columns() {
        return [
            ['key' => 'path', 'label' => 'Page'],
            ['key' => 'who', 'label' => 'Who', 'type' => 'short', 'sortable' => false, 'value' => fn($visit) => $visit->user?->name ?? $visit->ip],
            ['key' => 'source', 'label' => 'How they arrived', 'value' => fn($visit) => $visit->entry ? (Visits::SOURCES[$visit->source] ?? $visit->source) : ''],
            ['key' => 'referrer', 'label' => 'From', 'value' => fn($visit) => implode(', ', array_filter([$visit->referrer_url ?? $visit->referrer, $visit->search_term ? '“' . $visit->search_term . '”' : null, $visit->campaign]))],
            ['key' => 'device', 'label' => 'Using', 'value' => fn($visit) => implode(', ', array_filter([$visit->device, $visit->browser]))],
            ['key' => 'created_at', 'label' => 'When', 'type' => 'datetime'],
        ];
    }

    protected function canCreate() {
        return false;
    }

    protected function rowUrl($visit) {
        return null;
    }

    protected function deleteUrl($visit) {
        return null;
    }
}
