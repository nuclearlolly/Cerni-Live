@extends('user.layout')

@section('profile-title')
    {{ $user->name }}'s Favorites
@endsection

@section('profile-content')
    @if ($characters)
        {!! breadcrumbs(['Users' => 'users', $user->name => $user->url, 'Favorites' => $user->url . '/favorites', 'Own Characters' => $user->url . '/favorites/own-characters']) !!}
    @else
        {!! breadcrumbs(['Users' => 'users', $user->name => $user->url, 'Favorites' => $user->url . '/favorites']) !!}
    @endif

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        {{ $characters ? 'Own Character ' : '' }}Favorites
    </h1>

    @if ($characters)
        <p>These are {{ Auth::check() && Auth::user()->id == $user->id ? 'your' : $user->name . '\'s' }} favorites which feature <a href="{{ url($user->url . '/characters') }}">characters
                {{ Auth::check() && Auth::user()->id == $user->id ? 'you' : 'they' }} own</a>.</p>
    @endif

    @if (isset($favorites) && $favorites->count())
        {!! $favorites->render() !!}

        <div class="d-flex align-content-around flex-wrap mb-2">
            @foreach ($favorites as $submission)
                @include('galleries._thumb', ['submission' => $submission, 'gallery' => false])
            @endforeach
        </div>

        {!! $favorites->render() !!}
    @else
        <p>No favorites found!</p>
    @endif

@endsection
