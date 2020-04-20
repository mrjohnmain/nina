<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Reference</th>
                <th>Edited</th>
                <th>Published</th>
                <th>Active</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Title</th>
                <th>Reference</th>
                <th>Edited</th>
                <th>Published</th>
                <th>Active</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($posts as $post)

                <tr>
                    <td>
                        {!! link_to_route('admin.post.edit', $post->name , [$post->id], ['title' => 'Click to view post', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}
                    </td>
                    <td>{{ $post->reference }}</td>
                    <td>{{ $post->updated_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : '' }}</td>
                    <td><i class="far fa-{{ $post->active ? 'check-' : '' }}square" title="{{ $post->active ? 'Active' : 'Inactive' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>