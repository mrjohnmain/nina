@extends('nina::layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="tab-classic tab-auto" role="tabpanel">

                <ul class="nav nav-tabs" role="tablist">

                    @foreach($forms as $form)

                        <li class="nav-item">
                            <a class="nav-link" id="form-tab-{{ $form->id }}" data-bs-toggle="tab" data-bs-target="#form-{{ $form->id }}" aria-controls="form-{{ $form->id }}" >{{ $form->name }}</a>
                        </li>

                    @endforeach

                </ul>

                <div class="tab-content">
                
                    @foreach($forms as $form)

                        <div class="tab-pane fade" id="form-{{ $form->id }}" role="tabpanel" aria-labelledby="form-tab-{{ $form->id }}">

                            <div class="response-list" data-url="{{ route('admin.form.response.list', $form->id) }}">

                                @include('nina::admin.form.response.list', ['form' => $form])

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

@endsection