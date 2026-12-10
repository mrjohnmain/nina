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
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Action</th>
                                <th scope="col">Date</th>
                                <th scope="col">Success</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($logs as $log)

                                <tr>
                                    <td>{{ $log->user ? $log->user->name : 'N/A' }}</td>
                                    <td>{{ $log->email }}</td>
                                    <td>{{ ucwords($log->activity) }}</td>
                                    <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                    <td><i class="fa fa-{{ $log->success ? 'check-' : '' }}square"></i></td>
                                </tr>

                            @endforeach

                        </tbody>

                        <tfoot>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                                <th>Date</th>
                                <th>Success</th>
                            </tr>
                        </tfoot>

                    </table>

                </div>

            @else

                <div class="text-muted">

                    There are no logs to display

                </div>

            @endif

        </div>

    </div>

@endsection
