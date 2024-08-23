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

                <label>
                    {!! Form::hidden('new_window', 0) !!}
                    {!! Form::checkbox('new_window', 1, $link->new_window, ['class' => 'new-window toggle-switch', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '150', 'data-height' => '20', 'data-on' => 'New Window', 'data-off' => 'New Window']) !!}
                </label>

            </div>

            <div class="form-group col-sm-6 right">

                <label>
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, $link->active, ['title' => 'Active', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                </label>

            </div>

        </div>

        @if($link->exists)

            <div class="form-text text-muted text-end">
                Last updated on {{ $link->updated_at_date_formatted }}
            </div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($link->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}