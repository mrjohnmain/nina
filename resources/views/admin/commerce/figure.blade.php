{{-- One number, and how it has changed. Needs $label, $shown and, if it can be compared, $figure as [now, before] --}}
{? $change = isset($figure) ? \MrJohnMain\Nina\Helpers\Chart::change(...$figure) : null ?}

<div class="col-6 col-lg-4 col-xxl-2 mb-3">
    <div class="card h-100 figure-tile">
        <div class="card-body">
            <div>{{ $label }}</div>
            <div class="figure-value">{{ $shown }}</div>
            <div class="small text-muted" @if(!($comparable ?? true)) hidden @endif>
                @if($change)
                    <i class="fas fa-{{ ['up' => 'arrow-up', 'down' => 'arrow-down', 'level' => 'minus'][$change[0]] }}" aria-hidden="true"></i> {{ $change[1] }} on the time before
                @else
                    Nothing before to compare
                @endif
            </div>
        </div>
    </div>
</div>
