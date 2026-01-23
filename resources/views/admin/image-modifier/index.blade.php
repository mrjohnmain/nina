@extends('nina::layouts.admin')

@section('content')

    <div class="card modifier-container">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            {!! Form::open(['route' => ['admin.image-modifier.store'], 'method' => 'post', 'class' => 'image-modifier-create']) !!}

                {!! Form::hidden('id', $id) !!}

                <div class="form-group">

                    <div class="dropzone">
                        <div class="file-input file-input-image" data-url="{{ route('admin.image-modifier.image.store', date('U')) }}" data-id="{{ $id }}" data-type="modifier"></div>
                    </div>

                </div>

                <div class="form-group">

                    <label>Max Width (px)</label>

                    {!! Form::number('width', '', ['placeholder' => 'Automatic', 'class' => 'form-control width']) !!}

                </div>

                <div class="form-group">

                    <label>Max Height (px)</label>

                    {!! Form::number('height', '', ['placeholder' => 'Automatic', 'class' => 'form-control height']) !!}

                </div>

                <div class="form-group">

                    <label>Max File Size (kB)</label>

                    {!! Form::number('size', '', ['placeholder' => 'Automatic', 'class' => 'form-control size']) !!}

                </div>

                <div class="form-group">

                    <label>Watermark</label>

                    {!! Form::text('watermark', '', ['placeholder' => 'None', 'class' => 'form-control watermark']) !!}

                </div>

                <div class="text-end mt-3">

                    {!! Form::submit('Convert', ['class' => 'btn btn-md btn-primary']) !!}

                </div>

            {!! Form::close() !!}

        </div>

    </div>

@endsection
