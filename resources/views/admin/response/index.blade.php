@extends('nina::layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <ul class="nav nav-pills justify-content-end">
                <li class="nav-item">
                    {!! link_to_route('admin.response.index', 'All', [], ['class' => 'nav-link ' . (($blacklist ?? false) ? '' : 'active') ]) !!}
                </li>
                <li class="nav-item">
                    {!! link_to_route('admin.response.index', 'Valid Only', ['blacklist' => 1], ['class' => 'nav-link ' . (($blacklist ?? false) == 1 ? 'active' : '') ]) !!}
                </li>
                <li class="nav-item">
                    {!! link_to_route('admin.response.index', 'Blacklisted Only', ['blacklist' => 2], ['class' => 'nav-link ' . (($blacklist ?? false) == 2 ? 'active' : '') ]) !!}
                </li>
            </ul>

            <div class="tab-classic tab-auto" role="tabpanel">

                <ul class="nav nav-tabs state-save" role="tablist">

                    @foreach($forms as $form)

                        <li class="nav-item">
                            <a class="nav-link" id="form-tab-{{ $form->id }}" data-bs-toggle="tab" data-bs-target="#form-{{ $form->id }}" aria-controls="form-{{ $form->id }}" >{{ $form->name }}</a>
                        </li>

                    @endforeach

                </ul>

                <div class="tab-content">

                    @foreach($forms as $form)

                        <div class="tab-pane fade" id="form-{{ $form->id }}" role="tabpanel" aria-labelledby="form-tab-{{ $form->id }}">

                            <div class="response-list" data-url="{{ route('admin.form.response.list', $form->id, ['blacklist' => ($blacklist ?? 0)]) }}">

                                @include('nina::admin.form.response.list', ['form' => $form])

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

@endsection