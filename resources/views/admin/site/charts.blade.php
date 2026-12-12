{{-- The charts the site has added to a page in nina.json. Needs $charts, and to be in a row --}}
@foreach($charts as $chart)

    @if($chart['figure'])

        @include('nina::admin.commerce.figure', ['label' => $chart['name'], 'shown' => $chart['figure']['shown'], 'figure' => $chart['figure']['figure'] ?? null, 'comparable' => isset($chart['figure']['figure'])])

    @else

        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-header"><h2 class="h6 mb-0">{{ $chart['name'] }}</h2></div>
                <div class="card-body">
                    @if($chart['marks'] === null)
                        <p class="text-muted mb-0">This could not be shown. A developer can find out why in the site's log.</p>
                    @elseif($chart['marks']->isEmpty())
                        <p class="text-muted mb-0">Nothing to show.</p>
                    @else
                        @include('nina::admin.commerce.chart.' . $chart['type'], ['name' => $chart['name'], 'marks' => $chart['marks'], 'prefix' => $chart['prefix']])
                    @endif
                </div>
            </div>
        </div>

    @endif

@endforeach
