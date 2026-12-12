<?php

namespace MrJohnMain\Nina\Library;

use Laravel\Cashier\Cashier;
use MrJohnMain\Nina\Helpers\Chart;
use MrJohnMain\Nina\Models\Article;
use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Models\DashboardLayout;
use MrJohnMain\Nina\Models\FormResponse;
use MrJohnMain\Nina\Models\Help;
use MrJohnMain\Nina\Models\LogAccess;
use MrJohnMain\Nina\Models\LogUrl;
use MrJohnMain\Nina\Models\LogView;
use MrJohnMain\Nina\Models\LogVisit;
use MrJohnMain\Nina\Models\Page;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Product;

/**
 * What the admin area opens with: widgets that each person chooses from a library. Those that belong to a
 * component are not in the library of a site without it, and nothing is looked up for one nobody chose.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Dashboard extends Report
{
    protected const CONTENT = ['page' => Page::class, 'post' => Post::class, 'article' => Article::class];

    /** How many of a dashboard's twelve columns a widget can have */
    public const WIDTHS = ['quarter' => 3, 'third' => 4, 'half' => 6, 'full' => 12];

    /** How many of each kind a new dashboard has at most, how many go in a row, and the width that gives them */
    protected const DEFAULTS = ['attention' => [1, 1], 'figure' => [4, 4], 'trend' => [2, 2], 'list' => [3, 3]];

    protected const SITE_GROUP = 'This site';

    protected const LISTED = 8;

    protected const PAID_STATUSES = ['active', 'trialing', 'past_due'];

    protected $user;

    protected ?SalesReport $sales = null;

    /**
     * @param \MrJohnMain\Nina\Models\User $user Who it is for, as authors see less than admins
     * @param string [$range] One of RANGES
     */
    public function __construct($user, $range = self::DEFAULT_RANGE) {
        parent::__construct($range);

        $this->user = $user;

        if($this->has('commerce')) {
            $this->sales = app(SalesReport::class, ['range' => $this->range]);
        }
    }

    /**
     * Every widget this person could have
     * @return \Illuminate\Support\Collection By key, each with a name, description, group, type and a function that finds what it shows
     */
    public function library() {
        return once(fn() => collect(array_merge(
            $this->overviewWidgets(),
            $this->shopWidgets(),
            $this->visitWidgets(),
            $this->billingWidgets(),
            $this->peopleWidgets(),
            $this->contentWidgets(),
            $this->logWidgets(),
            $this->siteWidgets()
        )));
    }

    /**
     * The widgets someone has chosen, or is given until they do
     * @return \Illuminate\Support\Collection Each with a key and width
     */
    public function layout() {
        $saved = DashboardLayout::firstWhere('user_id', $this->user->id)?->widgets;

        // A component may have been turned off since
        return $saved === null ? $this->defaults() : collect($saved)->filter(fn($widget) => $this->library()->has($widget['key']))->values();
    }

    /**
     * Keep someone's choice
     * @param array $widgets Each with a key and width
     * @return void
     */
    public function save(array $widgets) {
        DashboardLayout::updateOrCreate(['user_id' => $this->user->id], ['widgets' => collect($widgets)->map(fn($widget) => ['key' => $widget['key'], 'width' => $widget['width']])->unique('key')->values()->all()]);
    }

    /**
     * Go back to what everyone starts with
     * @return void
     */
    public function reset() {
        DashboardLayout::where('user_id', $this->user->id)->delete();
    }

    /**
     * The chosen widgets, with what they show
     * @return \Illuminate\Support\Collection Each with a key, width, name, type and data, which is null if it failed
     */
    public function widgets() {
        return $this->layout()->map(function($chosen) {
            $widget = $this->library()[$chosen['key']];

            // One mistake must not take the rest of the page with it
            $data = rescue(fn() => ($found = $widget['data']()) === null ? null : collect($found)->toArray());

            return $chosen + ['name' => $widget['name'], 'description' => $widget['description'], 'type' => $widget['type'], 'data' => $data];
        });
    }

    /** A few of each kind, in the library's order, with each row filled */
    protected function defaults() {
        return collect(self::DEFAULTS)->flatMap(function($default, $kind) {
            [$most, $across] = $default;
            $widgets = $this->library()->filter(fn($widget) => $widget['default'] && $widget['kind'] === $kind)->take($most);
            $width = array_search(12 / max(1, min($across, $widgets->count())), self::WIDTHS);

            return $widgets->keys()->map(fn($key) => ['key' => $key, 'width' => $width]);
        })->concat($this->library()->filter(fn($widget) => $widget['group'] === self::SITE_GROUP)->map(fn($widget, $key) => ['key' => $key, 'width' => $widget['type'] === 'figure' ? 'quarter' : 'half'])->values())->values();
    }

    protected function widget($group, $type, $name, $description, callable $data, $default = false) {
        return ['group' => $group, 'type' => $type, 'kind' => in_array($type, ['bars', 'table']) ? 'list' : $type, 'name' => $name, 'description' => $description, 'default' => $default, 'data' => $data];
    }

    protected function overviewWidgets() {
        return ['attention' => $this->widget('Overview', 'attention', 'Needs attention', 'What is waiting for someone, with links to it.', fn() => $this->attention(), true)];
    }

    protected function shopWidgets() {
        if(!$this->sales) {
            return [];
        }

        $symbol = fn() => Currency::main()->symbol;
        $figures = fn() => once(fn() => $this->sales->figures());
        $group = config('nina.sections.commerce', 'Sales');

        return [
            'sales' => $this->widget($group, 'figure', 'Sales', 'What was paid, less refunds.', fn() => $this->figure($symbol() . number_format($figures()['sales'][0], 2), $figures()['sales']), true),
            'orders' => $this->widget($group, 'figure', 'Orders', 'How many orders were paid for.', fn() => $this->figure(number_format($figures()['orders'][0]), $figures()['orders']), true),
            'average-order' => $this->widget($group, 'figure', 'Average order', 'What each order came to.', fn() => $this->figure($figures()['average'][0] === null ? 'None' : $symbol() . number_format($figures()['average'][0], 2), $figures()['average'])),
            'checkouts' => $this->widget($group, 'figure', 'Checkouts finished', 'How many of the orders that were started were paid for.', fn() => $this->figure($figures()['finished'][0] === null ? 'None' : round($figures()['finished'][0]) . '%', $figures()['finished'])),
            'sales-trend' => $this->widget($group, 'trend', 'Sales over time', 'What was paid, less refunds, compared with the period before.', fn() => ['prefix' => $symbol(), 'points' => $this->pair($this->sales->timeline(), $this->sales->timeline(true), 'sales')], true),
            'best-sellers' => $this->widget($group, 'bars', 'Best sellers', 'The products that sold most.', fn() => $this->bars($this->sales->bestSellers(self::LISTED)->map(fn($row) => ['label' => $row['product']->name, 'value' => $row['units'], 'shown' => number_format($row['units']) . ' sold'])), true),
        ];
    }

    protected function visitWidgets() {
        if(!$this->has('visits')) {
            return [];
        }

        $seen = fn() => LogVisit::where('found', true);
        $arrivals = fn() => LogVisit::where('found', true)->where('entry', true);
        $people = 'distinct visitor';

        return [
            'visitors' => $this->widget('Visitors', 'figure', 'Unique visitors', 'How many different people came, however often.', fn() => $this->counted($seen(), $people), true),
            'page-views' => $this->widget('Visitors', 'figure', 'Page views', 'How many pages were looked at in total.', fn() => $this->counted($seen()), true),
            'pages-each' => $this->widget('Visitors', 'figure', 'Pages per visitor', 'How many pages each person looked at.', fn() => $this->pagesEach($seen()), !$this->sales && !$this->has('billing')),
            'visitors-trend' => $this->widget('Visitors', 'trend', 'Visitors over time', 'Different people each day, week or month, compared with the period before.', fn() => $this->trend($seen(), $people), true),
            'page-views-trend' => $this->widget('Visitors', 'trend', 'Page views over time', 'Compared with the period before.', fn() => $this->trend($seen())),
            'pages' => $this->widget('Visitors', 'table', 'Visitors by page', 'The most visited pages, with unique visitors and total views.', fn() => $this->visitTable($seen(), 'path', 'Page', true, 'Views'), true),
            'referrers' => $this->widget('Visitors', 'table', 'Referring sites', 'The sites whose links people followed here.', fn() => $this->visitTable($arrivals(), 'referrer', 'Site'), true),
            'referring-pages' => $this->widget('Visitors', 'table', 'Referring pages', 'The exact pages that linked here, where the other site says.', fn() => $this->visitTable($arrivals(), 'referrer_url', 'Page')),
            'sources' => $this->widget('Visitors', 'bars', 'How people arrive', 'Search engines, AI assistants, social media, email, campaigns and other sites.', fn() => $this->visitBars($arrivals(), 'source', Visits::SOURCES), true),
            'search-terms' => $this->widget('Visitors', 'table', 'Search terms', 'What people searched for to get here. Google and most others no longer say, so this is only those that do, and the keywords of adverts.', fn() => $this->visitTable($arrivals(), 'search_term', 'Term')),
            'search-pages' => $this->widget('Visitors', 'table', 'Pages found by searching', 'Where search engines lead people, which is the best clue to what they searched for.', fn() => $this->visitTable($arrivals()->where('source', 'search'), 'path', 'Page', true)),
            'landing-pages' => $this->widget('Visitors', 'table', 'Landing pages', 'The first pages people see.', fn() => $this->visitTable($arrivals(), 'path', 'Page', true)),
            'campaigns' => $this->widget('Visitors', 'table', 'Campaigns', 'Links with utm_campaign or utm_source, such as those in a newsletter.', fn() => $this->visitTable($arrivals(), 'campaign', 'Campaign')),
            'devices' => $this->widget('Visitors', 'bars', 'Devices', 'Computers, phones and tablets.', fn() => $this->visitBars($seen(), 'device')),
            'browsers' => $this->widget('Visitors', 'bars', 'Browsers', 'What people look at the site with.', fn() => $this->visitBars($seen(), 'browser')),
            'platforms' => $this->widget('Visitors', 'bars', 'Operating systems', 'What people\'s devices run.', fn() => $this->visitBars($seen(), 'platform')),
            'busy-hours' => $this->widget('Visitors', 'columns', 'Busiest hours', 'Page views by the hour of the day.', fn() => $this->busyHours($seen())),
            'broken-links' => $this->widget('Visitors', 'table', 'Broken links', 'Pages that do not exist, and what links to them.', fn() => $this->brokenLinks()),
            'recent-visits' => $this->widget('Visitors', 'table', 'Latest visits', 'Who looked at what most recently.', fn() => $this->recentVisits()),
        ];
    }

    protected function billingWidgets() {
        if(!$this->has('billing')) {
            return [];
        }

        $paying = fn() => $this->subscriptions()->whereIn('stripe_status', self::PAID_STATUSES)->where(fn($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()));
        $real = fn() => $this->subscriptions()->whereIn('stripe_status', [...self::PAID_STATUSES, 'canceled']);
        $plan = fn($which) => config('nina.plans.' . config('nina.billing.' . $which . '-plan'));

        return [
            'subscribers' => $this->widget('Subscriptions', 'figure', 'Paying subscribers', 'How many there are now, and how many joined and left.', fn() => [
                'shown' => number_format($paying()->count()),
                'note' => $real()->whereBetween('created_at', [$this->from, $this->to])->count() . ' joined, ' . $real()->whereBetween('ends_at', [$this->from, $this->to])->count() . ' left',
            ], true),
            'subscription-income' => $this->widget('Subscriptions', 'figure', 'Subscription income', 'The paid plan\'s price for each subscriber, rather than what Stripe took.', fn() => [
                'shown' => '£' . number_format($paying()->count() * (float) ($plan('paid')['price'] ?? 0), 2),
                'note' => 'A month, at today\'s price',
            ], true),
            'subscribers-trend' => $this->widget('Subscriptions', 'trend', 'New subscribers over time', 'Compared with the period before.', fn() => $this->trend($real()), true),
            'plans' => $this->widget('Subscriptions', 'bars', 'Users by plan', 'How many people pay, and how many do not.', function() use ($paying, $plan) {
                $count = $paying()->distinct()->count('user_id');
                $everyone = $this->users()->active()->where('level', 0)->count();

                return $this->bars(collect([($plan('paid')['name'] ?? 'Paid') => $count, ($plan('free')['name'] ?? 'Free') => max(0, $everyone - $count)])->map(fn($count, $name) => ['label' => $name, 'value' => $count])->values());
            }),
        ];
    }

    protected function peopleWidgets() {
        if(!$this->user->isAdmin()) {
            return [];
        }

        return [
            'users' => $this->widget('People', 'figure', 'New users', 'How many accounts were made.', fn() => $this->counted($this->users()), true),
            'users-trend' => $this->widget('People', 'trend', 'New users over time', 'Compared with the period before.', fn() => $this->trend($this->users()), true),
            'newest-users' => $this->widget('People', 'table', 'Newest users', 'The latest accounts.', fn() => $this->newestUsers()),
        ] + ($this->has('form') ? [
            'form-responses' => $this->widget('People', 'trend', 'Form responses over time', 'Leaving out those held as spam.', fn() => $this->trend(FormResponse::valid())),
        ] : []) + ($this->has('help') ? [
            'help-trend' => $this->widget('People', 'trend', 'Help tickets over time', 'Compared with the period before.', fn() => $this->trend(Help::query())),
        ] : []);
    }

    protected function contentWidgets() {
        if(!$this->viewed()) {
            return [];
        }

        return [
            'content-views' => $this->widget('Content', 'figure', 'Content views', 'How often pages, posts and other records were looked at.', fn() => $this->counted($this->views()), true),
            'content-views-trend' => $this->widget('Content', 'trend', 'Content views over time', 'Compared with the period before.', fn() => $this->trend($this->views()), true),
            'most-viewed' => $this->widget('Content', 'bars', 'Most viewed content', 'The records people looked at most, with links to edit them.', fn() => $this->bars($this->mostViewed()), !$this->has('visits')),
        ];
    }

    protected function logWidgets() {
        if(!$this->has('log')) {
            return [];
        }

        return [
            'logins' => $this->widget('Logs', 'figure', 'People who logged in', 'How many different accounts were used.', fn() => $this->counted(LogAccess::where('success', true)->whereNotNull('user_id'), 'distinct user_id')),
            'failed-logins' => $this->widget('Logs', 'trend', 'Failed logins over time', 'A sudden rise can mean someone is guessing passwords.', fn() => $this->trend(LogAccess::where('success', false))),
            'recent-logins' => $this->widget('Logs', 'table', 'Latest logins', 'Who logged in, or tried to.', fn() => $this->recentLogins()),
            'short-links' => $this->widget('Logs', 'bars', 'Most used short links', 'How often each was followed.', fn() => $this->bars(
                LogUrl::join('urls', 'urls.id', '=', 'log_urls.url_id')->whereBetween('log_urls.created_at', [$this->from, $this->to])
                    ->selectRaw('urls.code as code, count(*) as total')->groupBy('urls.code')->orderByDesc('total')->orderBy('code')->limit(self::LISTED)->get()
                    ->map(fn($row) => ['label' => $row->code, 'value' => (int) $row->total])
            )),
        ];
    }

    /** The charts in the site's nina.json */
    protected function siteWidgets() {
        return AdminCharts::definitions('dashboard')->mapWithKeys(fn($chart, $key) => ['site.' . $key => $this->widget(
            self::SITE_GROUP,
            $chart->type ?? 'bars',
            $chart->name ?? $key,
            $chart->description ?? 'Added by this site.',
            fn() => AdminCharts::widget($chart, $key)
        )])->all();
    }

    /**
     * What someone should look at, leaving out anything there is none of
     * @return array Each with a count, label, icon, url, whether that is a Vue page and whether it is urgent
     */
    protected function attention() {
        $waiting = collect();
        $add = fn($count, $label, $icon, $route, $urgent = false, $parameters = []) => $count ? $waiting->push(['count' => $count, 'label' => $label, 'icon' => $icon, 'url' => $route ? route($route, $parameters) : null, 'vue' => $route && AdminShell::isVue($route), 'urgent' => $urgent]) : null;

        if($this->sales) {
            $add($count = $this->sales->toSend()->count(), $count === 1 ? 'order to send' : 'orders to send', 'box', 'admin.order.index', true, ['filter' => 'send']);

            if(config('nina.commerce.track-stock')) {
                $stock = $this->sales->stock();
                $add($stock->where('quantity', 0)->count(), 'sold out', 'store-slash', 'admin.commerce.index', true);
                $add($stock->where('quantity', '>', 0)->where('quantity', '<=', (int) config('nina.commerce.low-stock'))->count(), 'running low', 'boxes-stacked', 'admin.commerce.index');
            }
        }

        if($this->has('billing')) {
            $add($count = $this->subscriptions()->where('stripe_status', 'past_due')->count(), $count === 1 ? 'subscription with a failed payment' : 'subscriptions with failed payments', 'credit-card', null, true);
        }

        if($this->has('help')) {
            $add($count = Help::open()->count(), $count === 1 ? 'open help ticket' : 'open help tickets', 'life-ring', 'admin.help.index', true, ['filter' => 'open']);
        }

        if($this->has('form')) {
            $add($count = FormResponse::valid()->where('created_at', '>=', now()->subWeek())->count(), ($count === 1 ? 'form response' : 'form responses') . ' this week', 'envelope', 'admin.response.index', false, ['filter' => 'valid']);
            $add($count = FormResponse::blacklisted()->where('created_at', '>=', now()->subWeek())->count(), ($count === 1 ? 'form response' : 'form responses') . ' held as spam this week', 'shield-halved', 'admin.response.index', false, ['filter' => 'held']);
        }

        if($this->has('log')) {
            $add($count = LogAccess::where('success', false)->where('created_at', '>=', now()->subDay())->count(), ($count === 1 ? 'failed login' : 'failed logins') . ' in the last day', 'user-lock', 'admin.log.access', false, ['filter' => 'failed']);
        }

        foreach($this->content() as $component => $class) {
            $drafts = $class::inactive()->when(!$this->user->isAdmin(), fn($query) => $query->where('user_id', $this->user->id))->count();
            $add($drafts, 'draft ' . \Str::plural($component, $drafts), 'pen', 'admin.' . $component . '.index', false, ['filter' => 'draft']);
        }

        return $waiting->all();
    }

    /**
     * What someone is most likely to want to add
     * @return array Each with a name and url
     */
    public function shortcuts() {
        return collect($this->content())->keys()->map(fn($component) => ['name' => 'New ' . $component, 'url' => route('admin.' . $component . '.create'), 'vue' => AdminShell::isVue('admin.' . $component . '.create')])->all();
    }

    /** Everything but content is for admins */
    protected function has($component) {
        return $this->user->isAdmin() && Component::enabled($component);
    }

    protected function content() {
        return array_filter(self::CONTENT, fn($component) => Component::enabled($component), ARRAY_FILTER_USE_KEY);
    }

    /** Kinds of record whose views are counted */
    protected function viewed() {
        return $this->content() + ($this->has('product') ? ['product' => Product::class] : []);
    }

    protected function views() {
        return LogView::whereIn('parent_type', array_map(fn($class) => (new $class)->getMorphClass(), array_values($this->viewed())));
    }

    protected function users() {
        return \MrJohnMain\Nina\Helpers\User::model()::query();
    }

    protected function subscriptions() {
        return Cashier::$subscriptionModel::query()->where('type', Billing::SUBSCRIPTION);
    }

    /** What is in a column, by how many people and how many times */
    protected function visitCounts($query, $column) {
        return $query->whereBetween('created_at', [$this->from, $this->to])->whereNotNull($column)
                    ->selectRaw($column . ' as label, count(distinct visitor) as visitors, count(*) as total')
                    ->groupBy($column)->orderByDesc('visitors')->orderByDesc('total')->orderBy($column);
    }

    protected function visitTable($query, $column, $heading, $linked = false, $times = 'Arrivals') {
        return ['headings' => [$heading, 'Visitors', $times], 'rows' => $this->visitCounts($query, $column)->limit(self::LISTED)->get()->map(fn($row) => [
            'label' => $row->label,
            'value' => (int) $row->visitors,
            'cells' => [number_format($row->visitors), number_format($row->total)],
            'url' => $linked ? url($row->label) : null,
        ])];
    }

    protected function visitBars($query, $column, array $names = []) {
        return $this->bars($this->visitCounts($query, $column)->limit(self::LISTED)->get()->map(fn($row) => ['label' => $names[$row->label] ?? $row->label, 'value' => (int) $row->visitors]));
    }

    protected function pagesEach($query) {
        $each = function($from, $to) use ($query) {
            $row = (clone $query)->whereBetween('created_at', [$from, $to])->selectRaw('count(*) as total, count(distinct visitor) as visitors')->first();

            return $row->visitors ? $row->total / $row->visitors : null;
        };

        $now = $each($this->from, $this->to);

        return $this->figure($now === null ? 'None' : number_format($now, 1), [$now, $each($this->earlier($this->from), $this->earlier($this->to))]);
    }

    protected function busyHours($query) {
        // The time is text in this form to every database
        $hours = $query->whereBetween('created_at', [$this->from, $this->to])->selectRaw('substr(created_at, 12, 2) as hour, count(*) as total')->groupBy('hour')->pluck('total', 'hour');

        return ['prefix' => '', 'rows' => $hours->isEmpty() ? [] : collect(range(0, 23))->map(fn($hour) => sprintf('%02d', $hour))->map(fn($hour) => ['label' => $hour . ':00', 'value' => (int) ($hours[$hour] ?? 0), 'shown' => number_format($hours[$hour] ?? 0)])];
    }

    protected function brokenLinks() {
        $rows = LogVisit::where('found', false)->whereBetween('created_at', [$this->from, $this->to])
                    ->selectRaw('path, coalesce(referrer_url, referrer) as linked_from, count(*) as total')
                    ->groupBy('path', 'linked_from')->orderByDesc('total')->orderBy('path')->limit(self::LISTED)->get();

        return ['headings' => ['Missing page', 'Linked from', 'Times'], 'rows' => $rows->map(fn($row) => ['label' => $row->path, 'value' => null, 'cells' => [$row->linked_from ?? 'This site', number_format($row->total)], 'url' => null])];
    }

    protected function recentVisits() {
        $visits = LogVisit::where('found', true)->latest()->latest('id')->limit(self::LISTED)->get();
        $names = $this->users()->withTrashed()->whereKey($visits->pluck('user_id')->filter())->pluck('name', 'id');

        return ['headings' => ['Page', 'Who', 'When'], 'rows' => $visits->map(fn($visit) => ['label' => $visit->path, 'value' => null, 'cells' => [$names[$visit->user_id] ?? $visit->ip, $visit->created_at->diffForHumans()], 'url' => url($visit->path)])];
    }

    protected function newestUsers() {
        return ['headings' => ['Name', 'Email', 'Joined'], 'rows' => $this->users()->latest()->latest('id')->limit(self::LISTED)->get()->map(fn($user) => [
            'label' => $user->name,
            'value' => null,
            'cells' => [$user->email, $user->created_at?->diffForHumans()],
            'url' => $user->level <= $this->user->level ? route('admin.user.edit', $user->id) : null,
            'vue' => true,
        ])];
    }

    protected function recentLogins() {
        return ['headings' => ['Who', 'Result', 'When'], 'rows' => LogAccess::with('user')->latest('id')->limit(self::LISTED)->get()->map(fn($log) => [
            'label' => $log->user?->name ?? ($log->email ?: 'Unknown'),
            'value' => null,
            'cells' => [$log->success ? 'Logged in' : ($log->message ?: 'Failed'), $log->created_at?->diffForHumans()],
            'url' => null,
        ])];
    }

    protected function mostViewed() {
        $rows = $this->views()->whereBetween('created_at', [$this->from, $this->to])
                    ->selectRaw('parent_type, parent_id, count(*) as total')
                    ->groupBy('parent_type', 'parent_id')->orderByDesc('total')->orderBy('parent_id')
                    ->limit(self::LISTED)->get();

        $kinds = collect($this->viewed())->mapWithKeys(fn($class, $component) => [(new $class)->getMorphClass() => $component]);
        $records = $rows->groupBy('parent_type')->map(fn($group, $type) => $this->viewed()[$kinds[$type]]::findMany($group->pluck('parent_id'))->keyBy('id'));

        return $rows->filter(fn($row) => $records[$row->parent_type]->has($row->parent_id))->map(function($row) use ($kinds, $records) {
            $record = $records[$row->parent_type][$row->parent_id];
            $route = 'admin.' . $kinds[$row->parent_type] . '.edit';

            return [
                'label' => $record->name,
                'detail' => ucfirst($kinds[$row->parent_type]),
                'value' => (int) $row->total,
                'shown' => number_format($row->total),
                'url' => $record->can_edit && AdminShell::isVue($route) ? route($route, $record->id) : null,
            ];
        })->values();
    }

    protected function figure($shown, array $compared) {
        return ['shown' => $shown, 'change' => Chart::change(...$compared)];
    }

    protected function bars($rows) {
        return ['prefix' => '', 'rows' => collect($rows)->map(fn($row) => $row + ['shown' => number_format($row['value']), 'detail' => null, 'url' => null])];
    }

    protected function counted($query, $what = '*') {
        $count = fn($from, $to) => (int) (clone $query)->whereBetween('created_at', [$from, $to])->selectRaw('count(' . $what . ') as total')->value('total');
        $now = $count($this->from, $this->to);

        return $this->figure(number_format($now), [$now, $count($this->earlier($this->from), $this->earlier($this->to))]);
    }

    protected function trend($query, $what = '*') {
        $timeline = fn($from, $to) => $this->spread(
            (clone $query)->toBase()->whereBetween('created_at', [$from, $to])->selectRaw('date(created_at) as day, count(' . $what . ') as total')->groupByRaw('date(created_at)')->get(),
            ['total' => 0],
            $from
        );

        return ['prefix' => '', 'points' => $this->pair($timeline($this->from, $this->to), $timeline($this->earlier($this->from), $this->earlier($this->to)), 'total')];
    }

    protected function pair($now, $before, $value) {
        return $now->map(fn($column, $index) => ['label' => $column['label'], 'now' => round($column[$value], 2), 'before' => round($before[$index][$value], 2)]);
    }
}
