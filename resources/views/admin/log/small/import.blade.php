@if($import_logs->isNotEmpty())

    <div class="card">
        <div class="card-header">
            Import Log
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Design</th>
                            <th>Filename</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($import_logs as $log)

                            <tr>
                                <td>{{ $log->user ? $log->user->name : 'N/A' }}</td>
                                <td>{{ $log->design ? $log->design->name : 'N/A' }}</td>
                                <td>{{ $log->filename }}</td>
                                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <div class="card-footer">
            <a href="{{ route('admin.log.import') }}">
                View Full Log
                <div class="float-right"><i class="fa fa-arrow-circle-right"></i></div>
            </a>
        </div>
    </div>

@endif