@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container form-show-container">

    <h1>{{ $form->name }}</h1>

    {!! \MrJohnMain\Nina\Library\Widget::render('form', $form->id) !!}

</div>

@endsection
