@extends('home.trades.listings.layout')

@section('trade-title')
    Expired Listings
@endsection

@section('trade-content')
    {!! breadcrumbs(['Trades' => 'trades/open', 'Listings' => 'trades/listings', 'Expired' => 'trades/listings/expired']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        My Trade Listings
    </h1>

    <p>Here are all of your trade listings. Listings are active for {{ $listingDuration }} days before they expire, after which they can be viewed via their permalink.</p>

    {!! $listings->render() !!}
    @foreach ($listings as $listing)
        @include('home.trades.listings._listing', [
            'listing' => $listing,
            'showStatus' => true,
        ])
    @endforeach
    {!! $listings->render() !!}
@endsection
