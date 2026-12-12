<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\DB;
use MrJohnMain\Nina\Models\LogView;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\OrderItem;
use MrJohnMain\Nina\Models\Product;

/**
 * How a shop is doing, for the admin area. A sale is an order that has been paid for and not
 * cancelled, on the day it was paid for. Money is in the main currency, at the rate of each order,
 * less anything refunded since. A site can bind its own class in place of this one.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class SalesReport {

    public const DEFAULT_RANGE = '30-days';

    /** Each with its name, how many columns, and what each column is */
    public const RANGES = [
        '7-days' => ['Last 7 days', 7, 'day'],
        '30-days' => ['Last 30 days', 30, 'day'],
        '13-weeks' => ['Last 13 weeks', 13, 'week'],
        '12-months' => ['Last 12 months', 12, 'month'],
    ];

    protected const DATE_FORMATS = ['day' => 'j M', 'week' => 'j M', 'month' => 'M Y'];

    public string $range;

    /** @var \Carbon\CarbonImmutable */
    public $from;

    /** @var \Carbon\CarbonImmutable */
    public $to;

    protected int $columns;

    protected string $unit;

    /**
     * @param string [$range] One of RANGES
     */
    public function __construct($range = self::DEFAULT_RANGE) {
        $this->range = is_string($range) && isset(self::RANGES[$range]) ? $range : self::DEFAULT_RANGE;
        [, $this->columns, $this->unit] = self::RANGES[$this->range];
        $this->to = now()->toImmutable();
        $this->from = $this->to->startOf($this->unit)->sub($this->unit, $this->columns - 1);
    }

    /**
     * The main figures, each with what it was over the same length of time before
     * @return array By name, as [now, before]
     */
    public function figures() {
        $now = $this->figuresBetween($this->from, $this->to);
        $before = $this->figuresBetween($this->earlier($this->from), $this->earlier($this->to));

        return collect($now)->map(fn($figure, $name) => [$figure, $before[$name]])->all();
    }

    /**
     * Sales for each day, week or month, including those with none
     * @return \Illuminate\Support\Collection Each with a label, orders and sales
     */
    public function timeline() {
        $columns = collect(range(0, $this->columns - 1))->mapWithKeys(function($index) {
            $start = $this->from->add($this->unit, $index);

            return [$start->toDateString() => ['label' => ($this->unit === 'week' ? 'Week of ' : '') . $start->format(self::DATE_FORMATS[$this->unit]), 'orders' => 0, 'sales' => 0.0]];
        })->all();

        // Grouped by day in the database, which every kind can do, and then into weeks or months
        $days = $this->sales($this->from, $this->to)->selectRaw('date(orders.charged_at) as day, count(*) as orders, ' . $this->takings() . ' as sales')->groupByRaw('date(orders.charged_at)')->get();

        foreach($days as $day) {
            $column = \Carbon\CarbonImmutable::parse($day->day)->startOf($this->unit)->toDateString();
            $columns[$column]['orders'] += $day->orders;
            $columns[$column]['sales'] += $day->sales;
        }

        return collect($columns)->values();
    }

    /**
     * The products that sold most
     * @param integer [$limit=10] How many
     * @return \Illuminate\Support\Collection Each with a product, units and sales, before any refunds
     */
    public function bestSellers($limit = 10) {
        $items = $this->itemsSold($this->from, $this->to)
                    ->selectRaw('order_items.product_id, sum(order_items.quantity) as units, sum((order_items.cost * order_items.quantity - order_items.discount) * 1.0 / orders.exchange_rate) as sales')
                    ->groupBy('order_items.product_id')
                    ->orderByDesc('units')->orderByDesc('sales')
                    ->limit($limit)->get();

        return $this->withProducts($items, 'product_id', fn($item) => ['units' => (int) $item->units, 'sales' => (float) $item->sales]);
    }

    /**
     * The products people looked at most, leaving out robots
     * @param integer [$limit=10] How many
     * @return \Illuminate\Support\Collection Each with a product, views and the units sold in the same time
     */
    public function mostViewed($limit = 10) {
        $views = LogView::where('parent_type', (new Product)->getMorphClass())
                    ->whereBetween('created_at', [$this->from, $this->to])
                    ->selectRaw('parent_id, count(*) as views')
                    ->groupBy('parent_id')->orderByDesc('views')->orderBy('parent_id')
                    ->limit($limit)->get();

        $units = $this->itemsSold($this->from, $this->to)->whereIn('order_items.product_id', $views->pluck('parent_id'))
                    ->selectRaw('order_items.product_id, sum(order_items.quantity) as units')->groupBy('order_items.product_id')->pluck('units', 'product_id');

        return $this->withProducts($views, 'parent_id', fn($view) => ['views' => (int) $view->views, 'units' => (int) ($units[$view->parent_id] ?? 0)]);
    }

    /**
     * What each currency brought in
     * @return \Illuminate\Support\Collection Each with a currency, orders and sales in the main currency
     */
    public function currencies() {
        $rows = $this->sales($this->from, $this->to)->selectRaw('orders.currency_id, count(*) as orders, ' . $this->takings() . ' as sales')->groupBy('orders.currency_id')->get()->sortByDesc('sales');
        $currencies = \MrJohnMain\Nina\Models\Currency::withTrashed()->findMany($rows->pluck('currency_id'))->keyBy('id');

        return $rows->map(fn($row) => ['currency' => $currencies->get($row->currency_id), 'orders' => (int) $row->orders, 'sales' => (float) $row->sales])->filter(fn($row) => $row['currency'])->values();
    }

    /**
     * How many there are of everything that can be bought, with the least first
     * @return \Illuminate\Support\Collection Each with a product, name and quantity
     */
    public function stock() {
        $stock = collect();

        foreach(Product::active()->with('vatRate', 'options.optionType', 'options.value', 'combinations')->lazyById() as $product) {
            $groups = $product->optionGroups();

            if($product->priceRange($groups)[0] > 0) {
                foreach($this->stockOf($product, $groups) as $name => $quantity) {
                    $stock->push(['product' => $product, 'name' => $name, 'quantity' => max(0, (int) $quantity)]);
                }
            }
        }

        return $stock->sortBy([['quantity', 'asc'], ['name', 'asc']])->values();
    }

    /**
     * Paid for, and still to be sent, with the oldest first
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function toSend() {
        return Order::new()->orderBy('charged_at')->orderBy('id');
    }

    protected function figuresBetween($from, $to) {
        $sales = (float) $this->sales($from, $to)->selectRaw($this->takings() . ' as sales')->value('sales');
        $orders = $this->sales($from, $to)->count();
        $started = Order::whereBetween('created_at', [$from, $to]);
        $count = (clone $started)->count();

        return [
            'sales' => $sales,
            'orders' => $orders,
            'average' => $orders ? $sales / $orders : null,
            'units' => (int) $this->itemsSold($from, $to)->sum('order_items.quantity'),
            'refunds' => (float) $this->sales($from, $to)->selectRaw('sum(coalesce(returned.refunded, 0) * 1.0 / orders.exchange_rate) as refunds')->value('refunds'),
            'finished' => $count ? 100 * (clone $started)->complete()->count() / $count : null,
        ];
    }

    protected function earlier($date) {
        return $this->unit === 'month' ? $date->subMonthsNoOverflow($this->columns) : $date->sub($this->unit, $this->columns);
    }

    protected function sales($from, $to) {
        $returned = DB::table('payments')->whereNull('deleted_at')->selectRaw('order_id, sum(refunded) as refunded')->groupBy('order_id');

        return Order::query()->toBase()
                    ->leftJoinSub($returned, 'returned', 'returned.order_id', '=', 'orders.id')
                    ->whereBetween('orders.charged_at', [$from, $to])
                    ->whereNull('orders.cancelled_at');
    }

    /** Multiplied by 1.0 because SQLite would otherwise divide whole amounts into whole amounts */
    protected function takings() {
        return 'sum((orders.cost - coalesce(returned.refunded, 0)) * 1.0 / orders.exchange_rate)';
    }

    protected function itemsSold($from, $to) {
        return OrderItem::query()->toBase()
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->whereNull('orders.deleted_at')
                    ->whereNull('orders.cancelled_at')
                    ->whereBetween('orders.charged_at', [$from, $to]);
    }

    protected function withProducts($rows, $key, callable $figures) {
        $products = Product::withTrashed()->findMany($rows->pluck($key))->keyBy('id');

        return $rows->filter(fn($row) => $products->has($row->$key))->map(fn($row) => ['product' => $products[$row->$key]] + $figures($row))->values();
    }

    protected function stockOf($product, $groups) {
        if($groups->isEmpty()) {
            return [$product->name => $product->quantity];
        }

        if($product->combines($groups)) {
            $list = $product->combinationList();

            // Too many to name, so they are counted together
            return $list ? $list->mapWithKeys(fn($combination) => [$product->name . ' (' . $combination['name'] . ')' => $combination['quantity']])->all() : [$product->name => $product->combinations->sum('quantity')];
        }

        return $groups->flatten()->mapWithKeys(fn($option) => [$product->name . ' (' . $option->name . ')' => $option->quantity])->all();
    }
}
