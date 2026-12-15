<p class="fs-5 fw-bold mb-0">{{ $poll->question }}</p>

@if($poll->show_results)

    {? $results = $poll->results() ?}

    <ul class="nina-app-list">
        @foreach($results as $result)
            <li>
                <div class="d-flex justify-content-between small mb-1">
                    <span class="fw-bold">{{ $result['option']->name }}</span>
                    <span>{{ $result['percent'] }}%</span>
                </div>
                <div class="progress" role="progressbar" aria-label="{{ $result['option']->name }}" aria-valuenow="{{ $result['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{ $result['percent'] }}%"></div>
                </div>
            </li>
        @endforeach
    </ul>

    <p class="nina-app-muted small mb-0">{{ trans_choice('nina::poll.votes', $results->sum('votes')) }}</p>

@endif

<p class="mb-0 fw-bold" role="status">{{ $poll->is_open ? __('nina::poll.thanks') : __('nina::poll.closed') }}</p>
