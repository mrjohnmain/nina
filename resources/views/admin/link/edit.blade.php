{!! Form::open(['route' => $link->exists ? ['admin.link.update', $link->id] : ['admin.link.store'], 'method' => ($link->exists ? 'put' : 'post'), 'class' => 'link-update ajax-form']) !!}

    {!! Form::hidden('id', $link->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            <label>Title</label>

            {!! Form::text('name', $link->name, ['placeholder' => 'Title', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>URL</label>

            {!! Form::text('url', $link->url, ['placeholder' => 'URL', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Content</label>

            {!! Form::textarea('content', $link->content, ['placeholder' => 'Content', 'class' => 'form-control', 'rows' => 1, 'cols' => null]) !!}

        </div>


        <div class="row">

            <div class="form-group col-sm-6">

                <div class="form-check form-switch">
                    {!! Form::hidden('new_window', 0) !!}
                    {!! Form::checkbox('new_window', 1, $link->new_window, ['class' => 'form-check-input new-window toggle-switch', 'role' => 'switch', 'aria-label' => 'New Window']) !!}
<label class="form-check-label ms-2">New Window</label>
                </div>

            </div>

            <div class="form-group col-sm-6 right">

                <div class="form-check form-switch">
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, $link->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
                </div>

            </div>

        </div>

        @if($link->exists)

            <div class="form-text text-muted text-end">
                Last updated on {{ $link->updated_at_date_formatted }}
            </div>

        @endif


        @include('nina::common.parameter', ['record' => $link])

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($link->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}