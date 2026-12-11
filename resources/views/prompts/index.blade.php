@extends('prompts.layout')

@section('prompts-title')
    Home
@endsection

@section('content')
    {!! breadcrumbs(['Prompts' => 'prompts']) !!}

    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Prompts</h1>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <img src="{{ asset('images/inventory.png') }}" alt="Prompts" />
                    <h5 class="card-title">Prompts</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="{{ url('prompts/prompt-categories') }}">Prompts Categories</a></li>
                    <li class="list-group-item"><a href="{{ url('prompts/prompts') }}">All Prompts</a></li>
                </ul>
            </div>
        </div>
    </div>
@endsection
