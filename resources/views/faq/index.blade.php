@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('sidebar-content')

    <p>We hope you'll find answers to all key questions here.</p>
    <p>If you still find yourself stuck you can open a {!! link_to_route('help.index', 'Help Ticket', [], ['title' => 'Open Help Ticket']) !!} for further support</p>

    <p>{!! \MrJohnMain\Nina\Helpers\Text::embed('faq-index') !!}</p>

@endsection

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ $title }}</div>

                    <div class="card-body">

                        @if($faqs->count())

                            <div class="accordion" id="accordion-faq">

                                @foreach($faqs as $index => $faq)

                                    <div class="card">
                                        <div class="card-header" id="faq-heading-{{ $faq->id }}">
                                            <h4 class="mb-0 clickable">
                                                <a data-toggle="collapse" data-target="#faq-{{ $faq->id }}" aria-expanded="true" aria-controls="faq-{{ $faq->id }}">
                                                    {{ $faq->name }}
                                                </a>
                                            </h4>
                                        </div>

                                        <div id="faq-{{ $faq->id }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="faq-heading-{{ $faq->id }}" data-parent="#accordion-faq">
                                            <div class="card-body">
                                                {!! nl2br(htmlentities($faq->content)) !!}
                                            </div>
                                        </div>
                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="form-text text-muted">There are no FAQs to display</div>

                        @endif

                    </div>

                </div>
            </div>

            <div class="col-md-4">

                @include('nina::common.sidebar')

            </div>
        </div>
    </div>

@endsection
