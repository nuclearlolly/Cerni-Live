@extends('prompts.layout')

@section('prompts-title')
    Home
@endsection

@section('content')
    {!! breadcrumbs(['Prompts' => 'prompts']) !!}

    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Prompts</h1>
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
