@extends('nina::layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-target="#help-open" id="help-open-tab" data-bs-toggle="tab" aria-controls="help-open" aria-selected="true">Open Tickets</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#help-completed" id="help-completed-tab" data-bs-toggle="tab" aria-controls="help-completed" aria-selected="true">Completed Tickets</a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="help-open" role="tabpanel" aria-labelledby="help-open-tab">

                    <div class="margin">

                        @if($help_open->count())

                            <div class="accordion" id="accordion-open-help">

                                @foreach($help_open as $index => $help)

                                    <div class="card">
                                        <div class="card-header" id="open-help-heading-{{ $help->id }}">
                                            <h4 class="mb-0 clickable">
                                                <a data-bs-toggle="collapse" data-bs-target="#open-help-{{ $help->id }}" aria-expanded="true" aria-controls="open-help-{{ $help->id }}">
                                                    {{ $help->name }}
                                                </a>
                                            </h4>
                                        </div>

                                        <div id="open-help-{{ $help->id }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="open-help-heading-{{ $help->id }}" data-bs-parent="#accordion-open-help">
                                            <div class="card-body">

                                                <p>{!! $help->content_parsed !!}</p>

                                                <div class="text-end mt-3">
                                                    {{ $help->created_at->format('d/m/Y H:i') }}
                                                    |

                                                    @if($help->hasFile())

                                                        {!! link_to_route('admin.help.download', $help->clean_filename, [$help->id], ['class' => 'download', 'title' => 'Download attachment']) !!}
                                                        |

                                                    @endif

                                                    {!! link_to_route('admin.help.show', 'View', [$help->id], ['title' => 'Click to view ticket']) !!}
                                                    |
                                                    {!! link_to_route('admin.help.destroy', 'Delete', [$help->id], ['class' => 'delete', 'title' => 'Delete Ticket', 'data-type' => 'ticket']) !!}

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <h4 class="mt-3  text-muted">You have no help open tickets to display</h4>

                        @endif

                    </div>

                </div>

                <div class="tab-pane fade" id="help-completed" role="tabpanel" aria-labelledby="help-completed-tab">

                    <div class="margin">

                        @if($help_closed->count())

                            <div class="accordion" id="accordion-closed-help">

                                @foreach($help_closed as $index => $help)

                                    <div class="card">
                                        <div class="card-header" id="closed-help-heading-{{ $help->id }}">
                                            <h4 class="mb-0 clickable">
                                                <a data-bs-toggle="collapse" data-bs-target="#closed-help-{{ $help->id }}" aria-expanded="true" aria-controls="closed-help-{{ $help->id }}">
                                                    {{ $help->name }}
                                                </a>
                                            </h4>
                                        </div>

                                        <div id="closed-help-{{ $help->id }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="closed-help-heading-{{ $help->id }}" data-bs-parent="#accordion-closed-help">
                                            <div class="card-body">

                                                <p>{!! $help->content_parsed !!}</p>

                                                <div class="text-end mt-3">
                                                    {{ $help->created_at->format('d/m/Y H:i') }}
                                                    |

                                                    @if($help->hasFile())
                                                        {!! link_to_route('admin.help.download', $help->clean_filename, [$help->id], ['class' => 'download', 'title' => 'Download attachment']) !!}
                                                        |
                                                    @endif

                                                    {!! link_to_route('admin.help.show', 'View', [$help->id], ['title' => 'Click to view ticket']) !!}
                                                    |
                                                    {!! link_to_route('admin.help.destroy', 'Delete', [$help->id], ['class' => 'delete', 'title' => 'Delete Ticket', 'data-type' => 'ticket']) !!}
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>


                        @else

                            <h4 class="mt-3 text-muted">You have no completed help tickets to display</h4>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
