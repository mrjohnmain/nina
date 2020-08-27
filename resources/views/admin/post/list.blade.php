@if($posts->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Reference</th>
                    <th>Edited</th>
                    <th>Published</th>
                    <th class="narrow">Active</th>
                    <th class="narrow" data-orderable="false"></th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Title</th>
                    <th>Reference</th>
                    <th>Edited</th>
                    <th>Published</th>
                    <th>Active</th>
                    <th class="narrow"></th>
                </tr>
            </tfoot>
            <tbody>

                @foreach($posts as $post)

                    <tr href="{{ route('admin.post.edit', [$post->id]) }}" title="Click to view post" class="modal-toggle record-container" data-toggle="modal" data-target="#remote-modal-wide">
                        <td>{{ $post->name }}</td>
                        <td>{{ $post->reference }}</td>
                        <td>{{ $post->updated_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : '' }}</td>
                        <td class="center" data-order="{{ $post->active ? 1 : '' }}"><i class="far fa-{{ $post->active ? 'check-' : '' }}square" title="{{ $post->active ? 'Active' : 'Inactive' }}"></i>
                        </td>
                        <td>
                            <a href="{{ route('admin.post.destroy', [$post->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Post" data-type="post" data-load=".post-list">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no posts in the system</div>

@endif