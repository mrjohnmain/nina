@extends('nina::layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            @if($logs->isNotEmpty())

                <div class="table-responsive">

                    <table class="table table-striped">

                        <thead>
                            <tr>
                                <th scope="col">User</th>
                                <th scope="col">Type</th>
                                <th scope="col">Record</th>
                                <th scope="col">Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($logs as $log)

                                <tr>
                                    <td>{{ $log->user ? $log->user->name : 'N/A' }}</td>
                                    <td>{{ $log->parent_type }}</td>
                                    <td>{{ $log->parent_id }}</td>
                                    <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <p>Nothing has been logged yet.</p>

            @endif

        </div>

    </div>

@endsection
