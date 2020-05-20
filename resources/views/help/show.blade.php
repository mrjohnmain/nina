@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">

                    <div class="help-status">{{ $help->status }}</div>

                    {{ $title }}

                </div>

                <div class="card-body">

                    <p>{!! $help->content_parsed !!}</p>

                    <div class="accordion" id="accordion-comment">

                        @foreach($help->comments as $index => $comment)

                            <div class="card">
                                <div class="card-header" id="comment-heading-{{ $comment->id }}">
                                    <h4 class="mb-0 clickable">
                                        <a data-toggle="collapse" data-target="#comment-{{ $comment->id }}" aria-expanded="true" aria-controls="comment-{{ $comment->id }}">
                                            {{ $comment->user->name }} {{ $comment->created_at->format('d/m/Y H:i') }}
                                        </a>
                                    </h4>
                                </div>

                                <div id="comment-{{ $comment->id }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="comment-heading-{{ $comment->id }}" data-parent="#accordion-comment">
                                    <div class="card-body">

                                        <p>{!! $comment->content_parsed !!}</p>

                                        <div class="text-right margin-top">

                                            @if($comment->hasFile())

                                                {!! link_to_route('help.comment.download', $comment->clean_filename, [$help->id, $comment->id], ['class' => 'download', 'title' => 'Download attachment']) !!}
                                                |

                                            @endif

                                            @if($comment->isMine())
                                            
                                                {!! link_to_route('help.comment.destroy', 'Delete', [$help->id, $comment->id], ['class' => 'delete', 'title' => 'Delete Comment', 'data-type' => 'ticket']) !!}

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>
        </div>

        <div class="col-md-4">

            @include('nina::common.sidebar')

        </div>
    </div>
</div>

@endsection

@section('sidebar-actions')

    <ul class="list-unstyled">

        @if($help->open)

            <li>{!! link_to_route('help.comment.create', 'Add Reply', [$help->id], ['title' => 'Click to add a reply to this ticket', 'class' => 'modal-toggle', 'data-target' => '#remote-modal', 'data-toggle' => 'modal']) !!}</li>

            <li>{!! link_to_route('help.close', 'Close Ticket', [$help->id], ['title' => 'Click to close this ticket', 'class' => 'help-close']) !!}</li>

        @else

            <li>{!! link_to_route('help.reopen', 'Reopen Ticket', [$help->id], ['title' => 'Click to reopen this ticket', 'class' => 'help-reopen']) !!}</li>

        @endif

    </ul>

@endsection

@section('sidebar-content')

    <p>All submitted help ticket will receive a reply. Please bear with us at times of high load.</p>

    <p>You can also check out the {!! link_to_route('faq.index', 'FAQs', [], ['title' => 'Frequently Asked Questions']) !!} to see if there is an answer to your query there</p>

    <p>{!! \MrJohnMain\Nina\Helpers\Text::embed('help-show') !!}</p>

@endsection
