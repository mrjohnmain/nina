{{--
    The opening-hours information as a table. Write it in the admin area with one line for each
    row, as "Days: hours", such as "Tuesday to Saturday: 11am to 3pm"
--}}
{? $lines = array_filter(array_map('trim', preg_split('/\R/', Information::get('opening-hours', '')))) ?}

@if($lines)

    <table class="opening-hours">
        @foreach($lines as $line)
            @if(str_contains($line, ':'))
                {? [$days, $hours] = array_map('trim', explode(':', $line, 2)) ?}
                <tr><th scope="row">{{ $days }}</th><td>{{ $hours }}</td></tr>
            @else
                <tr><td colspan="2">{{ $line }}</td></tr>
            @endif
        @endforeach
    </table>

@endif
