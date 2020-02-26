@extends('layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            @if($logs->isNotEmpty())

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

                            @foreach($logs as $log)

                                <tr>
                                    <td>{{ $log->user ? $log->user->name : 'N/A' }}</td>
                                    <td>{{ $log->design ? $log->design->name : 'N/A' }}</td>
                                    <td>{{ $log->filename }}</td>
                                    <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>

                            @endforeach

                        </tbody>

                        <tfoot>
                            <tr>
                                <th>Name</th>
                                <th>Design</th>
                                <th>Filename</th>
                                <th>Date</th>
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