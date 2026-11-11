{!! Form::open(['route' => $page->exists ? ['admin.page.update', $page->id] : ['admin.page.store'], 'method' => ($page->exists ? 'put' : 'post'), 'class' => 'page-update ajax-form']) !!}

    {!! Form::hidden('id', $page->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $page->identifier, ['class' => 'identifier']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body reference-source-container">

        <div class="form-group">

            <label>Title</label>

            {!! Form::text('name', $page->name, ['placeholder' => 'Title', 'class' => 'form-control ' . ($page->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Subtitle</label>

            {!! Form::text('subtitle', $page->subtitle, ['placeholder' => 'Subtitle', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', $page->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($page->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Template</label>

            {!! Form::select('template', \MrJohnMain\Nina\Library\Page::templates(), $page->template, ['placeholder' => 'Default', 'class' => 'form-control template']) !!} 

        </div>

        <div class="form-group">

            <label>Publish Date</label>

            <div class="input-group date datepicker">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                </div>
                {!! Form::text('published_at', $page->published_at ? $page->published_at->format('d/m/Y') : now()->format('d/m/Y'), ['placeholder' => 'Publish Date', 'class' => 'form-control', 'required' => 'required']) !!}
            </div>

        </div>

        <div class="form-group content-1">

            <label>Content Section 1</label>

            {!! Form::textarea('content', $page->content, ['placeholder' => 'Content Section 1', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.page.image.media', $page->identifier)]) !!}

        </div>

        <div class="form-group content-2 {{ \MrJohnMain\Nina\Library\Page::sectionCount($page->template) < 2 ? 'hidden' : '' }}">

            <label>Content Section 2</label>

            {!! Form::textarea('content_2', $page->content_2, ['placeholder' => 'Content Section 2', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.page.image.media', $page->identifier)]) !!}

        </div>

        <div class="form-group content-3 {{ \MrJohnMain\Nina\Library\Page::sectionCount($page->template) < 3 ? 'hidden' : '' }}">

            <label>Content Section 3</label>

            {!! Form::textarea('content_3', $page->content_3, ['placeholder' => 'Content Section 3', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.page.image.media', $page->identifier)]) !!}

        </div>

        <div class="form-group content-4 {{ \MrJohnMain\Nina\Library\Page::sectionCount($page->template) < 4 ? 'hidden' : '' }}">

            <label>Content Section 4</label>

            {!! Form::textarea('content_4', $page->content_4, ['placeholder' => 'Content Section 4', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.page.image.media', $page->identifier)]) !!}

        </div>

        @if(config('nina.media-for-images'))

            @include('nina::admin.media.embed.applied', ['record' => $page])

        @else

            <div class="form-group">

                <div class="dropzone">
                    <div class="file-input file-input-image" data-url="{{ route('admin.page.image.store', $page->identifier) }}" data-type="page" data-id="{{ $page->identifier }}" data-existing="{{ $page->exists ? route('admin.page.image.index', $page->id) : '' }}"></div>
                </div>

            </div>

        @endif

        @include('nina::common.parameter', ['record' => $page])

        <div class="clear">

            <div class="form-group float-end">
                {!! Form::hidden('active', 0) !!}
                <div class="form-check form-switch">
{!! Form::checkbox('active', 1, $page->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
</div>
            </div>

            <div class="form-group">
                {!! Form::hidden('registered', 0) !!}

                <div class="form-check form-switch">
{!! Form::checkbox('registered', 1, $page->registered, ['class' => 'form-check-input featured toggle-switch', 'role' => 'switch', 'aria-label' => 'Registered']) !!}
<label class="form-check-label ms-2">Registered</label>
</div>
            </div>

        </div>

        @if($page->exists)

            <div class="form-text text-muted text-end">
                Last updated on {{ $page->updated_at_date_formatted }}
            </div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($page->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}