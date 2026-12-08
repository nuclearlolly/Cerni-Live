@extends('home.layout')

@section('home-title')
    Redeem Code
@endsection

@section('home-content')
    {!! breadcrumbs(['Code Redemption' => 'redeem-code']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Code Redemption
    </h1>
    <p> Here you can redeem a code for prizes. Check in with the site's social media and updates to see if any codes have been posted.</p>

    <hr>
    <div class="text-center">
        {!! Form::open(['url' => 'redeem-code/redeem']) !!}
        {!! Form::text('code') !!}
        <br>
        <br>
        <div class="text-center">
            {!! Form::submit('Redeem', ['class' => 'btn btn-primary']) !!}
        </div>

        {!! Form::close() !!}
    </div>

    <div class="text-right mb-4">
        <a href="{{ url(Auth::user()->url . '/redeem-logs') }}">View logs...</a>
    </div>
@endsection


@section('scripts')
@endsection
