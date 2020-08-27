@if($articles->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Reference</th>
                    <th>Publish</th>
                    <th class="narrow">Registered</th>
                    <th class="narrow">Active</th>
                    <th class="narrow" data-orderable="false"></th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Title</th>
                    <th>Reference</th>
                    <th>Publish</th>
                    <th>Registered</th>
                    <th>Active</th>
                    <th class="narrow"></th>
                </tr>
            </tfoot>
            <tbody>

                @foreach($articles as $article)

                    <tr href="{{ route('admin.article.edit', [$article->id]) }}" title="Click to view article" class="modal-toggle" data-toggle="modal" data-target="#remote-modal-wide">
                        <td>{{ $article->name }}</td>
                        <td>{{ $article->reference }}</td>
                        <td>{{ $article->published_at ? $article->published_at->format('d/m/Y H:i') : 'N/A' }}</td>
                        <td class="center" data-order="{{ $article->registered ? 1 : '' }}"><i class="far fa-{{ $article->registered ? 'check-' : '' }}square" title="{{ $article->registered ? 'Registered User' : 'Registered User' }}"></i></td>
                        <td class="center" data-order="{{ $article->active ? 1 : '' }}"><i class="far fa-{{ $article->active ? 'check-' : '' }}square" title="{{ $article->active ? 'Active' : 'Inactive' }}"></i></td>
                        <td>
                            <a href="{{ route('admin.article.destroy', [$article->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Article" data-type="article" data-load=".article-list">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no articles in the system</div>

@endif