<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Reference</th>
                <th>Edited</th>
                <th>Active</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Title</th>
                <th>Reference</th>
                <th>Edited</th>
                <th>Active</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($articles as $article)

                <tr>
                    <td>
                        {!! link_to_route('admin.article.edit', $article->name , [$article->id], ['title' => 'Click to view article', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}
                    </td>
                    <td>{{ $article->reference }}</td>
                    <td>{{ $article->updated_at->format('d/m/Y H:i') }}</td>
                    <td><i class="far fa-{{ $article->active ? 'check-' : '' }}square" title="{{ $article->active ? 'Active' : 'Inactive' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>