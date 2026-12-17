@extends('layouts.app')

@section('title')
    Doom
@endsection

@section('content')
    {!! breadcrumbs(['Doom' => 'doom']) !!}
    <h1>
        <img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp">
        Doom
    </h1>
    <div class="text-center">
        <h1>Congratulations you found the Hidden Doom!</h1>
        <h2>Use the Code: TESTTESTTEST to claim a special reward!</h2>
    </div>
    <div class="card">
        <div class="card-body p-0">

            <iframe src="{{ url('doom/embed') }}" style="
                width:100%;
                height:900px;
                border:none;
                display:block;
            ">
            </iframe>

        </div>
    </div>
@endsection
