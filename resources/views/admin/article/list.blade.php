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

                <tr href="{{ route('admin.article.edit', [$article->id]) }}" title="Click to view article" class="modal-toggle" data-toggle="modal" data-target="#remote-modal-wide">
                    <td>{{ $article->name }}</td>
                    <td>{{ $article->reference }}</td>
                    <td>{{ $article->updated_at->format('d/m/Y H:i') }}</td>
                    <td><i class="far fa-{{ $article->active ? 'check-' : '' }}square" title="{{ $article->active ? 'Active' : 'Inactive' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>