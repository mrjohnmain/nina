@if($faqs->isNotEmpty())

    <p>Select an FAQ to edit</p>

    <div class="accordion sortable" id="accordion-faq" data-url="{{ route('admin.faq.sort') }}">

        @foreach($faqs as $index => $faq)

            <div class="card record-container" id="faq_id_{{ $faq->id}}">

                <div class="card-header" id="faq-heading-{{ $faq->id }}">
                    <h4 class="mb-0 clickable hover-collapse">
                        <div class="float-right">
                            <i class="far fa-{{ $faq->active ? 'check-' : '' }}square" title="{{ $faq->active ? 'Active' : 'Inactive' }}"></i>
                        </div>
                        <a data-toggle="collapse" data-target="#faq-{{ $faq->id }}" aria-expanded="true" aria-controls="faq-{{ $faq->id }}">
                            {{ $faq->name }}
                        </a>
                        <div class="collapse edit-navigation" id="faq-{{ $faq->id }}">

                            {!! link_to_route('admin.faq.edit', 'edit', [$faq->id], ['title' => 'Click to edit FAQ', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}
                            |
                            {!! link_to_route('admin.faq.destroy', 'delete', [$faq->id], ['class' => 'delete', 'title' => 'Delete FAQ', 'data-type' => 'faq']) !!}

                        </div>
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

    <div class="form-text text-muted">There are no FAQs in the system</div>

@endif