@extends('account.layout')

@section('account-title')
    Watching
@endsection

@section('account-content')
    {!! breadcrumbs(['My Account' => Auth::user()->url, 'Watching' => 'account/watching']) !!}

    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Watching</h1>
    <div class="alert alert-info mb-4">
        <p>This page is where you can see gallery submissionss from users that you watch. It will paginate when it hits 20 to make sure there is no lag if you follow a lot of people or someone who has a ton of art. Watching someone doesn't alert them. To
            unwatch someone, you must go to their profile.</p>
    </div>

    @if ($submissions->count())
        <div class="d-flex align-content-around flex-wrap mb-2">
            @foreach ($submissions as $submission)
                @include('account._thumb', ['submission' => $submission, 'gallery' => false])
            @endforeach
        </div>
        {!! $submissions->render() !!}
    @else
        <p>No submissions found from users you're watching.</p>
    @endif
@endsection
