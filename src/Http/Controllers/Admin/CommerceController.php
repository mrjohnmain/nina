<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\SalesReport;
use MrJohnMain\Nina\Library\StripePayments;

class CommerceController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    private const ORDERS_SHOWN = 8;

    private const STOCK_SHOWN = 10;

    /**
     * Show how the shop is doing
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, StripePayments $stripe)
    {
        $report = app(SalesReport::class, ['range' => $request->query('range')]);
        $stock = $report->stock();
        $low = (int) config('nina.commerce.low-stock');

        return view('nina::admin.commerce.index')
                    ->with('title', config('nina.sections.commerce', 'Sales'))
                    ->with('report', $report)
                    ->with('charts', \MrJohnMain\Nina\Library\AdminCharts::on('sales', ['report' => $report]))
                    ->with('ranges', SalesReport::RANGES)
                    ->with('figures', $report->figures())
                    ->with('timeline', $report->timeline())
                    ->with('best_sellers', $report->bestSellers())
                    ->with('most_viewed', $report->mostViewed())
                    ->with('currencies', $report->currencies())
                    ->with('to_send', $report->toSend()->with('currency')->limit(self::ORDERS_SHOWN)->get())
                    ->with('to_send_count', $report->toSend()->count())
                    ->with('can_sell', $stripe->available())
                    ->with('has_stock', $stock->isNotEmpty())
                    ->with('tracks_stock', config('nina.commerce.track-stock'))
                    ->with('low_stock', $low)
                    ->with('sold_out_count', $stock->where('quantity', 0)->count())
                    ->with('low_count', $stock->where('quantity', '>', 0)->where('quantity', '<=', $low)->count())
                    ->with('stock', $stock->take(self::STOCK_SHOWN));
    }
}
