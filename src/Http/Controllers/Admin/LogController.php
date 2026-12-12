<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\AdminSearch;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Models\LogAccess;
use MrJohnMain\Nina\Models\LogActivity;
use MrJohnMain\Nina\Models\LogUrl;
use MrJohnMain\Nina\Models\LogView;

class LogController extends ResourceController
{
    protected const LOGS = ['access' => 'Logins', 'activity' => 'Pages', 'view' => 'Content', 'url' => 'Short links'];

    protected const SEARCHES = ['access' => ['email', 'ip'], 'activity' => ['path', 'ip'], 'view' => [], 'url' => []];

    protected const MODELS = ['access' => LogAccess::class, 'activity' => LogActivity::class, 'view' => LogView::class, 'url' => LogUrl::class];

    protected $title = 'Log';

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected string $log = 'access';

    /**
     * There is a page for each
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function index(Request $request) {
        return redirect()->route('admin.log.access');
    }

    public function access(Request $request) {
        return $this->showLog($request, 'access');
    }

    public function activity(Request $request) {
        return $this->showLog($request, 'activity');
    }

    public function view(Request $request) {
        return $this->showLog($request, 'view');
    }

    public function url(Request $request) {
        return $this->showLog($request, 'url');
    }

    protected function showLog(Request $request, $log) {
        $this->log = $log;

        return parent::index($request);
    }

    protected function query() {
        return self::MODELS[$this->log]::query()->with(array_merge(['user'], $this->log === 'url' ? ['url'] : []));
    }

    protected function search($query, $term) {
        if(self::SEARCHES[$this->log]) {
            AdminSearch::matching($query, self::SEARCHES[$this->log], $term);
        }
        else {
            $query->whereHas('user', fn($users) => AdminSearch::matching($users, ['name', 'email'], $term));
        }
    }

    protected function filters() {
        return $this->log === 'access' ? [
            'success' => ['Successful', fn($query) => $query->where('success', true)],
            'failed' => ['Failed', fn($query) => $query->where('success', false)],
        ] : [];
    }

    protected function tabs($record = null) {
        return collect(self::LOGS)->map(fn($name, $log) => $this->tab($name, route('admin.log.' . $log), $log === $this->log))->values()->all();
    }

    protected function columns() {
        return [
            ['key' => 'who', 'label' => 'Who', 'sortable' => false, 'value' => fn($log) => $log->user?->name ?? ($log->email ?: 'Not logged in')],
            ...match($this->log) {
                'access' => [
                    ['key' => 'email', 'label' => 'Email'],
                    ['key' => 'activity', 'label' => 'Action', 'value' => fn($log) => ucfirst((string) $log->activity)],
                    ['key' => 'success', 'label' => 'Result', 'type' => 'badge', 'value' => fn($log) => $log->success ? ['Successful', 'good'] : [$log->message ?: 'Failed', 'neutral']],
                ],
                'activity' => [
                    ['key' => 'path', 'label' => 'Page'],
                    ['key' => 'browser', 'label' => 'Browser'],
                    ['key' => 'platform', 'label' => 'System'],
                ],
                'view' => [
                    ['key' => 'parent_type', 'label' => 'Kind', 'value' => fn($log) => \Str::headline(class_basename($log->parent_type))],
                    // One whose component is off may have no table to look in
                    ['key' => 'parent_id', 'label' => 'Record', 'value' => fn($log) => (Component::enabled(\Str::kebab(class_basename($log->parent_type))) ? $log->parent?->name : null) ?? '#' . $log->parent_id],
                ],
                'url' => [['key' => 'url', 'label' => 'Short link', 'sortable' => false, 'value' => fn($log) => $log->url ? $log->url->code . ', to ' . $log->url->url : 'Deleted']],
            },
            ['key' => 'ip', 'label' => 'IP address', 'type' => 'short', 'sortable' => false],
            ['key' => 'created_at', 'label' => 'When', 'type' => 'datetime'],
        ];
    }

    protected function canCreate() {
        return false;
    }

    protected function rowUrl($log) {
        return null;
    }

    protected function deleteUrl($log) {
        return null;
    }
}
