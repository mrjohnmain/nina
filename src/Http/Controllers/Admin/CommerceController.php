<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Inertia\Inertia;
use MrJohnMain\Nina\Helpers\Chart;
use MrJohnMain\Nina\Interfaces\VuePage;
use MrJohnMain\Nina\Library\AdminCharts;
use MrJohnMain\Nina\Library\Dashboard;
use MrJohnMain\Nina\Library\SalesReport;
use MrJohnMain\Nina\Library\StripePayments;
use MrJohnMain\Nina\Localisation\Currency;

class CommerceController extends \MrJohnMain\Nina\Http\Controllers\Controller implements VuePage
{
    private const ORDERS_SHOWN = 8;

    private const STOCK_SHOWN = 10;

    /**
     * Show how the shop is doing, with the same widgets as the dashboard
     *
     * @return \Inertia\Response
     */
    public function index(Request $request, StripePayments $stripe)
    {
        $report = app(SalesReport::class, ['range' => $request->query('range')]);

        return Inertia::render('Dashboard', [
            'title' => config('nina.sections.commerce', 'Sales'),
            'range' => $report->range,
            'ranges' => collect(SalesReport::RANGES)->map(fn($range, $key) => ['key' => $key, 'name' => $range[0]])->values(),
            'widths' => Dashboard::WIDTHS,
            'notices' => array_values(array_filter([
                $stripe->available() ? null : ['text' => 'Nobody can pay yet, as Stripe has not been set up. A developer needs to set its keys.', 'url' => null],
                $report->stock()->isEmpty() ? ['text' => 'There is nothing to buy yet. Give an active product a cost.', 'url' => route('admin.product.index')] : null,
            ])),
            'widgets' => [...$this->figures($report), ...$this->charts($report), ...$this->lists($report), ...$this->siteCharts($report)],
        ]);
    }

    private function widget($key, $type, $width, $name, $data) {
        return ['key' => $key, 'type' => $type, 'width' => $width, 'name' => $name, 'data' => $data];
    }

    private function figures($report) {
        $money = fn($amount) => $amount === null ? 'None' : Currency::display($amount);
        $count = fn($amount) => number_format($amount);

        $shown = [
            'sales' => ['Sales', $money],
            'orders' => ['Orders', $count],
            'average' => ['Average order', $money],
            'units' => ['Items sold', $count],
            'refunds' => ['Refunded', $money],
            'finished' => ['Checkouts finished', fn($share) => $share === null ? 'None' : round($share) . '%'],
        ];

        return collect($report->figures())->map(fn($figure, $key) => $this->widget($key, 'figure', 'third', $shown[$key][0], ['shown' => $shown[$key][1]($figure[0]), 'change' => Chart::change(...$figure)]))->values();
    }

    private function charts($report) {
        [$now, $before] = [$report->timeline(), $report->timeline(true)];
        $points = fn($value) => $now->map(fn($column, $index) => ['label' => $column['label'], 'now' => round($column[$value], 2), 'before' => round($before[$index][$value], 2)]);

        return [
            $this->widget('sales-trend', 'trend', 'half', 'Sales in ' . Currency::code(), ['prefix' => Currency::symbol(), 'points' => $points('sales')]),
            $this->widget('orders-trend', 'trend', 'half', 'Number of orders', ['prefix' => '', 'points' => $points('orders')]),
        ];
    }

    private function lists($report) {
        $bars = fn($rows, $empty) => ['prefix' => '', 'rows' => $rows->map(fn($row) => $row + ['url' => null]), 'empty' => $empty];
        $orders = fn($count) => $count . ' ' . \Str::plural('order', $count);
        $stock = $report->stock();
        $low = (int) config('nina.commerce.low-stock');
        $waiting = $report->toSend()->count();
        $to_send = $report->toSend()->with('currency')->limit(self::ORDERS_SHOWN)->get();
        $currencies = $report->currencies();
        $tracks_stock = config('nina.commerce.track-stock');

        return array_values(array_filter([
            $this->widget('to-send', 'table', 'half', 'Orders to send, ' . number_format($waiting) . ' now', [
                'headings' => ['Order', 'Customer', 'Paid', 'Total'],
                'rows' => $to_send->map(fn($order) => ['label' => $order->reference, 'value' => null, 'cells' => [$order->name, $order->charged_at->diffForHumans(), $order->display($order->cost)], 'url' => route('admin.order.show', $order->id), 'vue' => true]),
                'empty' => 'Everything paid for has been sent.',
                'more' => $waiting > $to_send->count() ? [number_format($waiting - $to_send->count()) . ' more', route('admin.order.index', ['filter' => 'send'])] : null,
            ]),
            $this->widget('stock', 'bars', 'half', 'Lowest stock, now', [
                'note' => $tracks_stock && $stock->isNotEmpty() ? number_format($stock->where('quantity', 0)->count()) . ' sold out, and ' . number_format($stock->where('quantity', '>', 0)->where('quantity', '<=', $low)->count()) . ' with ' . $low . ' or fewer left.' : null,
            ] + $bars(($tracks_stock ? $stock : collect())->take(self::STOCK_SHOWN)->map(fn($row) => [
                'label' => $row['name'],
                'value' => $row['quantity'],
                'shown' => number_format($row['quantity']) . ' left',
                'detail' => $row['quantity'] === 0 ? 'Sold out' : ($row['quantity'] <= $low ? 'Low' : null),
                'url' => route('admin.product.edit', $row['product']->id),
            ]), $tracks_stock ? 'There is nothing to buy yet.' : 'This site does not count its stock.')),
            $this->widget('best-sellers', 'bars', 'half', 'Best sellers', $bars($report->bestSellers()->map(fn($row) => ['label' => $row['product']->name, 'value' => $row['units'], 'shown' => number_format($row['units']) . ' sold', 'detail' => Currency::display($row['sales']) . ' before refunds']), 'Nothing has been sold in this period.')),
            $this->widget('most-viewed', 'bars', 'half', 'Most popular, by how often their pages were seen', $bars($report->mostViewed()->map(fn($row) => ['label' => $row['product']->name, 'value' => $row['views'], 'shown' => number_format($row['views']) . ' ' . \Str::plural('view', $row['views']), 'detail' => number_format($row['units']) . ' sold']), 'No product\'s page has been seen in this period.')),
            $currencies->count() > 1 ? $this->widget('currencies', 'bars', 'half', 'Sales by currency, in ' . Currency::code(), $bars($currencies->map(fn($row) => ['label' => $row['currency']->name, 'value' => $row['sales'], 'shown' => Currency::display($row['sales']), 'detail' => $orders($row['orders'])]), '')) : null,
        ]));
    }

    /** Those in the site's nina.json */
    private function siteCharts($report) {
        return AdminCharts::definitions('sales')->map(fn($chart, $key) => $this->widget('site.' . $key, $chart->type ?? 'bars', ($chart->type ?? 'bars') === 'figure' ? 'third' : 'half', $chart->name ?? $key, AdminCharts::widget($chart, $key, ['report' => $report])))->values();
    }
}
