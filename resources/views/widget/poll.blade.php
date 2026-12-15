<div class="widget nina-app nina-poll" data-nina-poll data-failed-label="{{ __('nina::poll.failed') }}">

    @include('nina::widget.partials.bar', ['icon' => 'square-poll-vertical', 'title' => __('nina::widget.poll'), 'aside' => $poll->closes_at && $poll->is_open ? __('nina::poll.closes', ['time' => $poll->closes_at->format('j M, H:i')]) : null])

    <div class="nina-app-body" data-poll-body>
        @include('nina::widget.poll.' . ($show_form ? 'form' : 'results'))
    </div>

</div>
