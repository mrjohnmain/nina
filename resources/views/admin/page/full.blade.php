@extends('nina::layouts.admin')

@section('sidebar-actions')

    @if($page->exists)

        <div class="mt-2 form-text text-muted text-right">
            Last updated on {{ $page->updated_at_date_formatted }}
        </div>

    @endif

    <div class="form-group text-right">

        {!! link_to_route('admin.page.index', 'Cancel', [], ['class' => 'btn btn-md btn-secondary', 'title' => 'Cancel your edit']) !!}

        {!! Form::submit($page->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

    </div>

    <hr />

    <div class="form-group">

        <label>Publish Date</label>

        <div class="input-group date datepicker">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
            </div>
            {!! Form::text('published_at', $page->published_at ? $page->published_at->format('d/m/Y') : now()->format('d/m/Y'), ['placeholder' => 'Publish Date', 'class' => 'form-control', 'required' => 'required']) !!}
        </div>

    </div>

    @include('nina::common.parameter', ['record' => $page])

    <hr />

    <div class="form-group text-center">
        {!! Form::hidden('active', 0) !!}
        {!! Form::checkbox('active', 1, $page->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
    </div>

    <div class="form-group text-center">
        {!! Form::hidden('registered', 0) !!}

        {!! Form::checkbox('registered', 1, $page->registered, ['class' => 'featured toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '120', 'data-height' => '20', 'data-on' => 'Registered', 'data-off' => 'Registered']) !!}
    </div>

@endsection

@section('prefix')

    {!! Form::open(['route' => $page->exists ? ['admin.page.update', $page->id] : ['admin.page.store'], 'method' => ($page->exists ? 'put' : 'post'), 'class' => 'page-update full-screen-edit']) !!}

    {!! Form::hidden('id', $page->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $page->identifier, ['class' => 'identifier']) !!}

@endsection

@section('postfix')

    {!! Form::close() !!}

@endsection

@section('content')

    <div class="card full-edit-container">

        <div class="card-header">

            @if($page->exists)

                <div class="float-right">

                    {!! link_to_route('page.show', 'View', [$page->reference, 'preview' => true], ['class' => 'btn btn-md btn-secondary', 'target' => '_BLANK', 'title' => 'View This Page']) !!}

                </div>

            @endif

            {{ $title }}

        </div>

        <div class="card-body">

            <div class="reference-source-container">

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

                    <label>Content</label>

                    {!! Form::textarea('content', $page->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.page.image.media', $page->identifier)]) !!}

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

            </div>

        </div>

    </div>

@endsection
