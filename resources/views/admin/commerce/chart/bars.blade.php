{{-- A bar for each of a few things, largest first or however they are given. Needs $name, and $marks, each with a label, value, shown and, if wanted, a url, note and status --}}
{? $largest = $marks->max('value') ?}

<figure class="chart" aria-label="{{ $name }}">

    <ul class="chart-bars">
        @foreach($marks as $mark)
            <li class="chart-bar">

                <div class="chart-bar-name">
                    @if(empty($mark['url']))
                        <span>{{ $mark['label'] }}</span>
                    @else
                        <a href="{{ $mark['url'] }}" class="{{ $mark['class'] ?? '' }}" @if(!empty($mark['class'])) data-wide="true" @endif>{{ $mark['label'] }}</a>
                    @endif

                    @if(!empty($mark['note']))
                        <small class="text-muted text-nowrap">{{ $mark['note'] }}</small>
                    @endif

                    @if(!empty($mark['status']))
                        @include('nina::admin.commerce.stock-status', ['status' => $mark['status']])
                    @endif
                </div>

                <div class="chart-bar-track">
                    @if($mark['value'] > 0)
                        <span style="--share: {{ \MrJohnMain\Nina\Helpers\Chart::share($mark['value'], $largest) / 100 }}"></span>
                    @endif
                    <strong>{{ $mark['shown'] }}</strong>
                </div>

            </li>
        @endforeach
    </ul>

</figure>
