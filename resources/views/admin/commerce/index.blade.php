@extends('nina::layouts.admin')

@section('content')

{? $money = fn($amount) => \MrJohnMain\Nina\Localisation\Currency::display($amount ?? 0) ?}
{? $symbol = \MrJohnMain\Nina\Localisation\Currency::symbol() ?}

@include('nina::admin.commerce.setup')

<nav class="btn-group mb-3 flex-wrap" aria-label="How far back">
    @foreach($ranges as $key => [$name])
        <a href="{{ route('admin.commerce.index', ['range' => $key]) }}" class="btn btn-sm {{ $key === $report->range ? 'btn-primary text-white' : 'btn-outline-secondary' }}" @if($key === $report->range) aria-current="true" @endif>{{ $name }}</a>
    @endforeach
</nav>

<div class="row">
    @include('nina::admin.commerce.figure', ['label' => 'Sales', 'shown' => $money($figures['sales'][0]), 'figure' => $figures['sales']])
    @include('nina::admin.commerce.figure', ['label' => 'Orders', 'shown' => number_format($figures['orders'][0]), 'figure' => $figures['orders']])
    @include('nina::admin.commerce.figure', ['label' => 'Average order', 'shown' => $figures['average'][0] === null ? 'None' : $money($figures['average'][0]), 'figure' => $figures['average']])
    @include('nina::admin.commerce.figure', ['label' => 'Items sold', 'shown' => number_format($figures['units'][0]), 'figure' => $figures['units']])
    @include('nina::admin.commerce.figure', ['label' => 'Refunded', 'shown' => $money($figures['refunds'][0]), 'figure' => $figures['refunds']])
    @include('nina::admin.commerce.figure', ['label' => 'Checkouts finished', 'shown' => $figures['finished'][0] === null ? 'None' : round($figures['finished'][0]) . '%', 'figure' => $figures['finished']])
</div>

<div class="row">

    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header"><h2 class="h6 mb-0">Sales in {{ \MrJohnMain\Nina\Localisation\Currency::code() }}</h2></div>
            <div class="card-body">
                @include('nina::admin.commerce.chart.columns', ['name' => 'Sales', 'prefix' => $symbol, 'marks' => $timeline->map(fn($column) => ['label' => $column['label'], 'value' => $column['sales'], 'shown' => $money($column['sales']), 'note' => $column['orders'] . ' ' . Str::plural('order', $column['orders'])])])
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header"><h2 class="h6 mb-0">Number of orders</h2></div>
            <div class="card-body">
                @include('nina::admin.commerce.chart.columns', ['name' => 'Orders', 'prefix' => '', 'marks' => $timeline->map(fn($column) => ['label' => $column['label'], 'value' => $column['orders'], 'shown' => number_format($column['orders']) . ' ' . Str::plural('order', $column['orders'])])])
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header"><h2 class="h6 mb-0">Best sellers, by how many</h2></div>
            <div class="card-body">
                @if($best_sellers->isNotEmpty())
                    @include('nina::admin.commerce.chart.bars', ['name' => 'Best sellers', 'marks' => $best_sellers->map(fn($row) => ['label' => $row['product']->name, 'value' => $row['units'], 'shown' => number_format($row['units']) . ' sold', 'note' => $money($row['sales']) . ' before refunds'])])
                @else
                    <p class="text-muted mb-0">Nothing has been sold in this time.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header"><h2 class="h6 mb-0">Most popular, by how often their pages were seen</h2></div>
            <div class="card-body">
                @if($most_viewed->isNotEmpty())
                    @include('nina::admin.commerce.chart.bars', ['name' => 'Most popular', 'marks' => $most_viewed->map(fn($row) => ['label' => $row['product']->name, 'value' => $row['views'], 'shown' => number_format($row['views']) . ' ' . Str::plural('view', $row['views']), 'note' => number_format($row['units']) . ' sold'])])
                @else
                    <p class="text-muted mb-0">No product's page has been seen in this time.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header"><h2 class="h6 mb-0">Lowest stock, now</h2></div>
            <div class="card-body">
                @if(!$tracks_stock)
                    <p class="text-muted mb-0">This site does not count its stock.</p>
                @elseif($has_stock)
                    <p>{{ number_format($sold_out_count) }} sold out, and {{ number_format($low_count) }} with {{ $low_stock }} or fewer left.</p>
                    @include('nina::admin.commerce.chart.bars', ['name' => 'Lowest stock', 'marks' => $stock->map(fn($row) => ['label' => $row['name'], 'value' => $row['quantity'], 'shown' => number_format($row['quantity']) . ' left', 'url' => route('admin.product.edit', $row['product']->id), 'class' => 'modal-toggle', 'status' => $row['quantity'] === 0 ? 'sold-out' : ($row['quantity'] <= $low_stock ? 'low' : null)])])
                @else
                    <p class="text-muted mb-0">There is nothing to buy yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header"><h2 class="h6 mb-0">Orders to send, {{ number_format($to_send_count) }} now</h2></div>
            <div class="card-body">
                @include('nina::admin.commerce.to-send')
            </div>
        </div>
    </div>

    @if($currencies->count() > 1)

        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-header"><h2 class="h6 mb-0">Sales by currency, in {{ \MrJohnMain\Nina\Localisation\Currency::code() }}</h2></div>
                <div class="card-body">
                    @include('nina::admin.commerce.chart.bars', ['name' => 'Sales by currency', 'marks' => $currencies->map(fn($row) => ['label' => $row['currency']->name, 'value' => $row['sales'], 'shown' => $money($row['sales']), 'note' => $row['orders'] . ' ' . Str::plural('order', $row['orders'])])])
                </div>
            </div>
        </div>

    @endif

    @include('nina::admin.site.charts')

</div>

@endsection
