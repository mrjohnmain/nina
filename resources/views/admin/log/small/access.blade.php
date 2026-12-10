@if($access_logs->isNotEmpty())

    <div class="card">
        <div class="card-header">
            Access Log
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped">

                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Action</th>
                            <th scope="col">Date</th>
                            <th scope="col">Success</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($access_logs as $log)

                            <tr>
                                <td>{{ $log->user ? $log->user->name : 'N/A' }}</td>
                                <td>{{ $log->email }}</td>
                                <td>{{ ucwords($log->activity) }}</td>
                                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td><i class="fa fa-{{ $log->success ? 'check-' : '' }}square"></i></td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <div class="card-footer">
            <a href="{{ route('admin.log.access') }}">
                View Full Log
                <div class="float-end"><i class="fa fa-arrow-circle-right"></i></div>
            </a>
        </div>
    </div>

@endif