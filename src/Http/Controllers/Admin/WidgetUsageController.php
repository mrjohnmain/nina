<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\LogWidget;

/**
 * Each time a widget was shown or used, newest first
 */
class WidgetUsageController extends ResourceController
{
    protected const SEARCHED = ['widget', 'action', 'reference', 'path'];

    protected $title = 'Widget Usage';

    protected $singular = 'Widget use';

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function getClassName() {
        return LogWidget::class;
    }

    protected function filters() {
        return [
            'today' => ['Today', fn($query) => $query->where('created_at', '>=', now()->startOfDay())],
            'week' => ['Last 7 days', fn($query) => $query->where('created_at', '>=', now()->subDays(7))],
            'month' => ['Last 30 days', fn($query) => $query->where('created_at', '>=', now()->subDays(30))],
            'used' => ['Used, not only shown', fn($query) => $query->where('action', '!=', 'view')],
        ];
    }

    protected function columns() {
        return [
            ['key' => 'created_at', 'label' => 'When', 'type' => 'datetime'],
            ['key' => 'widget', 'label' => 'Widget'],
            ['key' => 'action', 'label' => 'What', 'type' => 'badge', 'value' => fn($use) => [ucfirst(str_replace('-', ' ', $use->action)), $use->action === 'view' ? 'neutral' : 'good']],
            ['key' => 'reference', 'label' => 'Which'],
            ['key' => 'path', 'label' => 'Page'],
        ];
    }

    protected function nameOf($use) {
        return $use->widget . ' ' . $use->action;
    }

    protected function canCreate() {
        return false;
    }

    protected function rowUrl($use) {
        return null;
    }

    protected function deleteUrl($use) {
        return null;
    }
}
