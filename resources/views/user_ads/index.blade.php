@extends('user_ads.layout')

@section('title')
    User Ads
@endsection

@section('user_ads-content')
    {!! breadcrumbs(['User Ads' => 'user_ads']) !!}

    <div class="text-right mb-3">
        <a class="btn btn-primary" href="{{ url('user_ads/new') }}">
            <i class="fas fa-plus"></i> Create New User Ad
        </a>
        @if (Auth::check() && Auth::user()->hasPower('manage_user_ads'))
            <a class="btn btn-primary" href="{{ url('admin/user_ads') }}">
                <i class="fas fa-crown"></i> Ad Moderation
            </a>
        @endif
    </div>

    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        User Ads</h1>

    <ul class="list-group">
        @if (count($user_ads))
            {!! $user_ads->render() !!}
            @foreach ($user_ads as $ad)
                @include('user_ads._user_ads', ['user_ads' => $ad, 'page' => false])
            @endforeach
            {!! $user_ads->render() !!}
        @else
            <div>No ads have been posted yet.</div>
        @endif
    </ul>
@endsection
