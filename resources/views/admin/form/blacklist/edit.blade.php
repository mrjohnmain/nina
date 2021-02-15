<tr>

    <td>
        {!! Form::text('blacklist_pattern[]', $blacklist->pattern, ['placeholder' => 'Pattern', 'class' => 'form-control', 'required' => 'required']) !!}
    </td>

    <td class="narrow">
        <a class="form-blacklist-remove btn btn-xs btn-danger" title="Delete Blacklist">
            <i class="fa fa-trash"></i>
        </a>
    </td>

</tr>