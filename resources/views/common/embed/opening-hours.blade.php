{{--
    The opening-hours information as a table. Write it in the admin area with one line for each
    row, as "Days: hours", such as "Tuesday to Saturday: 11am to 3pm". Another information
    record can be given as $reference.
--}}
{? $lines = \MrJohnMain\Nina\Library\OpeningHours::lines(Information::get($reference ?? 'opening-hours', '')) ?}

@if($lines)

    <table class="opening-hours">
        @foreach($lines as $line)
            @if(count($line) === 2)
                <tr><th scope="row">{{ $line[0] }}</th><td>{{ $line[1] }}</td></tr>
            @else
                <tr><td colspan="2">{{ $line[0] }}</td></tr>
            @endif
        @endforeach
    </table>

@endif
