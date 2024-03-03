<li>
    <div class="input-group">

        {!! Form::text('blacklist_pattern[]', $blacklist->pattern, ['placeholder' => 'Pattern', 'class' => 'form-control', 'required' => 'required']) !!}

        <button class="form-blacklist-remove btn btn-xs btn-danger" title="Delete Blacklist">
            <i class="fa fa-trash"></i>
        </button>

    </div>
</li>