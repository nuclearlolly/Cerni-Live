@extends('home.layout')

@section('home-title')
    Trades
@endsection

@section('home-content')
    {!! breadcrumbs(['Trades' => 'trades/open']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Trades
    </h1>

    <p>Here are your trades.</p>

    <div class="text-right">
        <a href="{{ url('trades/listings') }}" class="btn btn-dark">View Trade Listings</a>
        <a href="{{ url('trades/listings/create') }}" class="btn btn-secondary">New Trade Listing</a>
        <a href="{{ url('trades/create') }}" class="btn btn-primary">New Trade</a>
    </div>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link {{ set_active('trades/proposals*') }}" href="{{ url('trades/proposals') }}">Proposals</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ set_active('trades/open*') }}" href="{{ url('trades/open') }}">Open</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ set_active('trades/pending*') }}" href="{{ url('trades/pending') }}">Pending</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ set_active('trades/completed*') }}" href="{{ url('trades/completed') }}">Completed</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ set_active('trades/rejected*') }}" href="{{ url('trades/rejected') }}">Rejected</a>
        </li>
    </ul>

    {!! $trades->render() !!}
    @foreach ($trades as $trade)
        @include('home.trades._trade', ['trade' => $trade])
    @endforeach
    {!! $trades->render() !!}
@endsection
