@if($faqs->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th class="narrow">Active</th>
                    <th class="narrow" data-orderable="false"></th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Name</th>
                    <th>Active</th>
                    <th></th>
                </tr>
            </tfoot>
            <tbody>

                @foreach($faqs as $faq)

                    <tr href="{{ route('admin.faq.edit', [$faq->id]) }}" title="Click to view FAQ" class="modal-toggle record-container" data-toggle="modal" data-target="#remote-modal-wide">
                        <td>{{ $faq->name }}</td>
                        <td class="center"><i class="far fa-{{ $faq->active ? 'check-' : '' }}square" title="{{ $faq->active ? 'Active' : 'Inactive' }}"></i></td>
                        <td>
                            <a href="{{ route('admin.faq.destroy', [$faq->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Post" data-type="faq" data-load=".faq-list">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no frequently asked questions in the system</div>

@endif