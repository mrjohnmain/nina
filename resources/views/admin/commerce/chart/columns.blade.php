{{-- A column for each day, week or month. Needs $name, and $marks, each with a label, value, shown and note. $prefix goes before the numbers on the axis --}}
{? $ceiling = \MrJohnMain\Nina\Helpers\Chart::ceiling($marks->max('value')) ?}
{? $every = max(1, (int) ceil($marks->count() / 7)) ?}

<figure class="chart" aria-label="{{ $name }}">

    <div class="chart-plot">

        <div class="chart-ticks" aria-hidden="true">
            @foreach([$ceiling, $ceiling / 2, 0] as $tick)
                <span>{{ ($prefix ?? '') . \MrJohnMain\Nina\Helpers\Chart::compact($tick) }}</span>
            @endforeach
        </div>

        <div class="chart-columns chart-marks" tabindex="0" role="group" aria-label="{{ $name }}. Use the arrow keys to hear each value">
            @foreach($marks as $mark)
                <div class="chart-column" data-tip="{{ $mark['shown'] }}" data-tip-label="{{ $mark['label'] }}{{ empty($mark['note']) ? '' : ', ' . $mark['note'] }}"><span style="height: {{ \MrJohnMain\Nina\Helpers\Chart::share($mark['value'], $ceiling) }}%"></span></div>
            @endforeach
        </div>

        <div class="chart-labels" aria-hidden="true">
            @foreach($marks as $index => $mark)
                <span>{{ $index % $every ? '' : str_replace('Week of ', '', $mark['label']) }}</span>
            @endforeach
        </div>

    </div>

    <details>
        <summary>Show as a table</summary>
        <table class="table table-sm">
            <thead><tr><th scope="col">When</th><th scope="col" class="text-end">{{ $name }}</th></tr></thead>
            <tbody>
                @foreach($marks as $mark)
                    <tr><td>{{ $mark['label'] }}</td><td class="text-end">{{ $mark['shown'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </details>

</figure>
